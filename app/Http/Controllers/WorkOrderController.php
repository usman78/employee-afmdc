<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\LeaveAuth;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderApproval;
use App\Models\WorkOrderFile;
use App\Notifications\WorkOrderUpdateNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WorkOrderController extends Controller
{
    private const ADMIN_SERVICES = [
        'vehicle_maintenance' => 'Repair and maintenance of college vehicles',
        'gbh_heavy_vehicle_maintenance' => 'Repair and maintenance of GBH heavy vehicles',
        'employee_allotted_vehicle' => 'Repair and maintenance of vehicles allotted to employees',
        'horticulture' => 'Plants, clay pots, civil work, gardening and horticulture',
    ];

    public function index()
    {
        $user = auth()->user();
        $myOrders = WorkOrder::with(['requester', 'serviceDepartment'])->where('requester_id', $user->emp_code)->latest()->get();
        $pending = WorkOrder::with(['requester', 'serviceDepartment'])
            ->whereIn('id', WorkOrderApproval::query()->select('work_order_id')->where('approver_id', $user->emp_code)->where('status', 'pending'))
            ->orWhereHas('approvals', fn ($q) => $q->where('status', 'pending')->whereNull('approver_id')->whereIn('role', $this->rolesFor($user)))
            ->latest()->get()->filter(fn ($order) => $this->isCurrentApprover($order, $user));
        $isCommercial = $this->isCommercial($user);
        $commercialOrders = $isCommercial
            ? WorkOrder::with(['requester', 'serviceDepartment'])
                ->where(function ($query) {
                    $query->whereIn('current_step', ['commercial_quote', 'commercial_final'])
                        ->orWhere(function ($completion) {
                            $completion->where('current_step', 'completion')
                                ->where(function ($route) {
                                    $route->where('execution_mode', 'outsourced')->orWhere('work_type', 'admin_dop');
                                });
                        });
                })->latest()->get()
            : collect();
        $completionOrders = $user->isBoss()
            ? WorkOrder::with(['requester', 'serviceDepartment'])
                ->where('current_step', 'completion')
                ->where('service_department', $user->dept_code)
                ->where(function ($query) {
                    $query->where('execution_mode', 'in_house')->orWhere('work_type', 'in_house');
                })
                ->latest()->get()
            : collect();

        return view('work-orders.index', compact('myOrders', 'pending', 'commercialOrders', 'completionOrders', 'isCommercial'));
    }

    public function create()
    {
        $departments = Department::orderBy('dept_desc')->get(['dept_code', 'dept_desc']);
        $isAdminDepartment = str_contains(strtolower((string) (auth()->user()->department->dept_desc ?? '')), 'ADMINISTRATION');
        return view('work-orders.create', compact('departments', 'isAdminDepartment'));
    }

    public function store(Request $request)
    {
        $isAdminDepartment = str_contains(strtolower((string) (auth()->user()->department->dept_desc ?? '')), 'ADMINISTRATION');
        $validated = $request->validate([
            'service_department' => ['required', 'string', 'max:20'],
            'service_type' => ['nullable', Rule::in(array_keys(self::ADMIN_SERVICES))],
            'nature' => ['required', Rule::in(['normal', 'urgent'])],
            'description' => ['required', 'string', 'max:10000'],
            'justification' => ['required', 'string', 'max:10000'],
        ]);
        if (! Department::where('dept_code', $validated['service_department'])->exists()) {
            return redirect()->route('work-orders.create')->withInput()->withErrors(['service_department' => 'Choose a valid service department.']);
        }
        $adminService = $isAdminDepartment && $this->isAdminDepartment($validated['service_department']);
        if ($adminService) {
            $request->validate(['service_type' => ['required', Rule::in(array_keys(self::ADMIN_SERVICES))]]);
        }

        $user = auth()->user();
        $order = DB::transaction(function () use ($validated, $user, $adminService) {
            $order = WorkOrder::create([
                'requester_id' => $user->emp_code,
                'requester_department' => $user->dept_code,
                'operating_unit' => (string) $user->dept_code === '1056' ? 'GBH' : 'AFMDC',
                'service_department' => $validated['service_department'],
                'service_type' => $adminService ? self::ADMIN_SERVICES[$validated['service_type']] : null,
                'work_type' => $adminService ? 'admin_dop' : 'repair',
                'admin_category' => $adminService ? $validated['service_type'] : null,
                'nature' => $validated['nature'],
                'description' => $validated['description'],
                'justification' => $validated['justification'],
                'status' => $adminService ? 'pending_commercial_quote' : 'awaiting_service_assessment',
                'current_step' => $adminService ? 'commercial_quote' : 'service_assessment',
                'cycle' => 1,
            ]);
            if ($adminService) {
                // Admin DOP chains begin at Manager Admin; estimate is required before amount tiers are known.
                $this->notifyCommercial($order, 'An Admin DOP work order is ready for its initial estimate.');
            } else {
                $hodCode = $this->hodForDepartment($validated['service_department']);
                $this->addApproval($order, 1, 'service_hod', 'portal', $hodCode);
                if ($hodCode) {
                    User::where('emp_code', $hodCode)->first()?->notify(new WorkOrderUpdateNotification($order->id, 'A work order is waiting for your serviceability assessment.'));
                }
            }
            return $order;
        });

        return redirect()->route('work-orders.show', $order)->with('success', 'Work order submitted.');
    }

    public function show(WorkOrder $workOrder)
    {
        $workOrder->load(['requester', 'serviceDepartment', 'approvals', 'files']);
        $user = auth()->user();
        if (! $this->canViewOrder($workOrder, $user)) {
            return redirect()->route('work-orders.index')->with('error', 'You do not have access to this work order.');
        }
        $current = $this->currentApproval($workOrder);
        $canAct = $current && $this->isCurrentApprover($workOrder, $user);
        $canCombineManagerApproval = $canAct
            && $current->role === 'service_hod'
            && $workOrder->operating_unit !== 'GBH'
            && in_array((string) $user->emp_code, array_map('strval', config('work_orders.approvers.manager_admin', [])), true);
        return view('work-orders.show', compact('workOrder', 'current', 'canAct', 'canCombineManagerApproval'));
    }

    public function decision(Request $request, WorkOrder $workOrder)
    {
        $approval = $this->currentApproval($workOrder);
        if (! ($approval && $approval->approval_type === 'portal' && $this->isCurrentApprover($workOrder, auth()->user()))) {
            return $this->redirectWithActionError($workOrder, auth()->user(), 'This approval is no longer awaiting your action. The work order has been refreshed.');
        }
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'remarks' => ['nullable', 'string', 'max:4000'],
        ]);
        if ($approval->role === 'service_hod') {
            $validated = array_merge($validated, $request->validate([
                'remarks' => ['required', 'string', 'max:4000'],
                'repairability' => ['required_if:decision,approved', Rule::in(['repairable', 'not_repairable'])],
                'execution_mode' => ['required_if:repairability,repairable', 'nullable', Rule::in(['in_house', 'outsourced'])],
            ]));
        }
        DB::transaction(function () use ($approval, $workOrder, $validated) {
            $approval->update(['status' => $validated['decision'], 'decided_by' => auth()->user()->emp_code, 'remarks' => $validated['remarks'] ?? null, 'decided_at' => now()]);
            if ($validated['decision'] === 'rejected') {
                if ($approval->role === 'service_hod') {
                    $workOrder->update(['status' => 'rejected_by_hod', 'current_step' => null, 'closed_at' => now()]);
                } else {
                    $workOrder->update(['status' => 'rejected', 'current_step' => null, 'closed_at' => now()]);
                }
                return;
            }
            if ($approval->role === 'service_hod' && $validated['decision'] === 'approved') {
                $workOrder->update([
                    'repairability' => $validated['repairability'],
                    'execution_mode' => $validated['repairability'] === 'repairable' ? $validated['execution_mode'] : null,
                    'assessment_remarks' => $validated['remarks'],
                ]);
            }
            if ($approval->role === 'service_hod' && $validated['decision'] === 'approved' && $validated['repairability'] === 'not_repairable') {
                $workOrder->update(['status' => 'not_repairable_closed', 'current_step' => null, 'closed_at' => now()]);
                User::where('emp_code', $workOrder->requester_id)->first()?->notify(new WorkOrderUpdateNotification($workOrder->id, 'Your work order was assessed as not repairable and has been closed.'));
                return;
            }
            if ($approval->role === 'service_hod') {
                if ($workOrder->cycle > 1) {
                    if ($workOrder->execution_mode === 'in_house') {
                        $this->routeInHouseAfterHod($workOrder);
                    } else {
                        $roles = $workOrder->admin_category ? $this->adminChain($workOrder) : $this->outsourcedChain($workOrder);
                        $this->startApprovalChain($workOrder, $roles);
                        $workOrder->update(['status' => 'pending_approval', 'current_step' => 'approval']);
                    }
                } elseif ($workOrder->execution_mode === 'in_house') {
                    $this->routeInHouseAfterHod($workOrder);
                } else {
                    $workOrder->update(['status' => 'pending_commercial_quote', 'current_step' => 'commercial_quote']);
                    $this->notifyCommercial($workOrder, 'A work order was assessed as outsourced and needs an initial estimate.');
                }
            } else {
                $this->advance($workOrder);
            }
        });
        $message = 'Decision recorded. The work order has advanced to its next step.';
        if ($approval->role === 'service_hod') {
            if ($validated['decision'] === 'rejected') {
                $message = 'Your rejection was recorded. The work order is closed.';
            } elseif (($validated['repairability'] ?? null) === 'not_repairable') {
                $message = 'Assessment recorded: the work is not repairable or the service is unavailable. The work order is closed and the requester has been notified.';
            } elseif (($validated['execution_mode'] ?? null) === 'outsourced') {
                $message = $workOrder->cycle > 1
                    ? 'Outsourcing was recommended again. The previous estimate is retained and the financial approval chain has restarted.'
                    : 'In-house service is unavailable. The work order has been recommended for outsourcing and sent to Commercial for an initial estimate.';
            } elseif (($validated['execution_mode'] ?? null) === 'in_house') {
                $combined = $workOrder->operating_unit !== 'GBH'
                    && in_array((string) auth()->user()->emp_code, array_map('strval', config('work_orders.approvers.manager_admin', [])), true);
                $message = $combined
                    ? 'In-house work recommended. Your HOD recommendation and Manager Admin approval were recorded together; the work order is now in progress.'
                    : 'In-house work recommended. The work order has been sent to '.($workOrder->operating_unit === 'GBH' ? 'DGM' : 'Manager Admin').' for approval.';
            }
        }

        return redirect()->route('work-orders.show', $workOrder)->with('success', $message);
    }

    public function commercialQuote(Request $request, WorkOrder $workOrder)
    {
        if (! ($this->isCommercial(auth()->user()) && $workOrder->current_step === 'commercial_quote')) {
            return $this->redirectWithActionError($workOrder, auth()->user(), 'This estimate is no longer awaiting Commercial action.');
        }
        $v = $request->validate([
            'provisional_amount' => ['required', 'numeric', 'min:0.01'],
            'tentative_target_date' => ['required', 'date'],
            'vendor_name' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:4000'],
        ]);
        DB::transaction(function () use ($workOrder, $v) {
            $workOrder->update([
                'provisional_amount' => $v['provisional_amount'],
                'tentative_target_date' => $v['tentative_target_date'],
                'vendor_name' => $v['vendor_name'],
                'target_completion_date' => $v['tentative_target_date'],
                'commercial_remarks' => $v['remarks'] ?? null,
            ]);
            $roles = $workOrder->admin_category ? $this->adminChain($workOrder) : $this->outsourcedChain($workOrder);
            $this->startApprovalChain($workOrder, $roles);
            $workOrder->update(['status' => 'pending_approval', 'current_step' => 'approval']);
        });
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Estimate recorded and approvals routed.');
    }

    public function physicalApproval(Request $request, WorkOrder $workOrder)
    {
        $approval = $this->currentApproval($workOrder);
        if (! ($approval && $approval->approval_type === 'physical' && (string) $workOrder->requester_id === (string) auth()->user()->emp_code)) {
            return $this->redirectWithActionError($workOrder, auth()->user(), 'Physical approval evidence is not currently requested for this work order.');
        }
        $request->validate(['evidence' => ['required', 'image', 'max:10240']]);
        DB::transaction(function () use ($request, $workOrder) {
            $path = $request->file('evidence')->store('work-orders/'.$workOrder->id, 'local');
            $pending = $workOrder->approvals()->where('cycle', $workOrder->cycle)->where('approval_type', 'physical')->where('status', 'pending')->get();
            foreach ($pending as $approval) {
                $approval->update(['status' => 'approved', 'decided_by' => auth()->user()->emp_code, 'evidence_path' => $path, 'decided_at' => now()]);
                WorkOrderFile::create(['work_order_id' => $workOrder->id, 'approval_id' => $approval->id, 'uploaded_by' => auth()->user()->emp_code, 'kind' => 'physical_approval', 'path' => $path, 'original_name' => $request->file('evidence')->getClientOriginalName()]);
            }
            $this->advance($workOrder);
        });
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Signed approval evidence uploaded.');
    }

    public function commercialFinal(Request $request, WorkOrder $workOrder)
    {
        if (! ($this->isCommercial(auth()->user()) && $workOrder->current_step === 'commercial_final')) {
            return $this->redirectWithActionError($workOrder, auth()->user(), 'Commercial final processing is not currently pending for this work order.');
        }
        $v = $request->validate(['vendor_name' => ['required', 'string', 'max:255'], 'remarks' => ['nullable', 'string', 'max:4000']]);
        $workOrder->update([
            'vendor_name' => $v['vendor_name'],
            'target_completion_date' => $workOrder->target_completion_date ?? $workOrder->tentative_target_date,
            'commercial_remarks' => $v['remarks'] ?? $workOrder->commercial_remarks,
            'status' => 'in_progress',
            'current_step' => 'completion',
        ]);
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Work order moved to in progress.');
    }

    public function complete(Request $request, WorkOrder $workOrder)
    {
        if (! $this->canComplete($workOrder, auth()->user())) {
            return $this->redirectWithActionError($workOrder, auth()->user(), 'Completion details are not currently requested from you for this work order.');
        }
        $v = $request->validate([
            'execution_remarks' => ['required', 'string', 'max:4000'],
            'completed_on' => ['required', 'date'],
            'actual_amount' => ['required', 'numeric', 'min:0'],
            'vendor_name' => ['nullable', 'string', 'max:255'],
            'evidence' => ['nullable', 'image', 'max:10240'],
        ]);
        $completion = [
            'actual_amount' => $v['actual_amount'],
            'execution_remarks' => $v['execution_remarks'],
            'completed_on' => $v['completed_on'],
            'status' => 'awaiting_acknowledgement',
            'current_step' => 'acknowledgement',
            'acknowledgement_due_at' => now()->addWeek(),
        ];
        if ($this->isCommercial(auth()->user()) && ! empty($v['vendor_name'])) {
            $completion['vendor_name'] = $v['vendor_name'];
        }
        $workOrder->update($completion);
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('work-orders/'.$workOrder->id, 'local');
            WorkOrderFile::create(['work_order_id' => $workOrder->id, 'uploaded_by' => auth()->user()->emp_code, 'kind' => 'completion', 'path' => $path, 'original_name' => $request->file('evidence')->getClientOriginalName()]);
        }
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Completion details recorded. The requester has one week to acknowledge or reject.');
    }

    public function acknowledge(Request $request, WorkOrder $workOrder)
    {
        if (! ($workOrder->current_step === 'acknowledgement' && (string) $workOrder->requester_id === (string) auth()->user()->emp_code)) {
            return $this->redirectWithActionError($workOrder, auth()->user(), 'Requester acknowledgement is not currently pending for this work order.');
        }
        $v = $request->validate(['decision' => ['required', Rule::in(['acknowledged', 'rejected'])], 'remarks' => ['nullable', 'required_if:decision,rejected', 'string', 'max:4000']]);
        if ($v['decision'] === 'acknowledged') {
            $workOrder->update(['status' => 'completed', 'current_step' => null, 'acknowledged_at' => now(), 'closed_at' => now()]);
        } else {
            $workOrder->increment('cycle');
            $workOrder->update(['status' => 'awaiting_service_assessment', 'current_step' => 'service_assessment', 'acknowledgement_remarks' => $v['remarks'], 'acknowledgement_due_at' => null, 'acknowledged_at' => null]);
            $hodCode = $this->hodForDepartment($workOrder->service_department);
            $this->addApproval($workOrder, 1, 'service_hod', 'portal', $hodCode, $workOrder->cycle);
            if ($hodCode) {
                User::where('emp_code', $hodCode)->first()?->notify(new WorkOrderUpdateNotification($workOrder->id, 'A rejected completion has been returned for a new serviceability assessment.'));
            }
        }
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Requester response recorded.');
    }

    public function downloadFile(WorkOrderFile $file)
    {
        $order = $file->workOrder;
        if (! $this->canViewOrder($order, auth()->user())) {
            return redirect()->route('work-orders.index')->with('error', 'You do not have access to this attachment.');
        }
        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    private function startApprovalChain(WorkOrder $order, array $roles): void
    {
        foreach ($roles as $index => $role) {
            $physical = in_array($role, ['ED', 'DMD', 'MT'], true);
            $this->addApproval($order, $index + 1, $role, $physical ? 'physical' : 'portal', $this->configuredApprover($role));
        }
    }

    private function routeInHouseAfterHod(WorkOrder $order): void
    {
        $role = $order->operating_unit === 'GBH' ? 'DGM' : 'manager_admin';
        $approverCode = $this->configuredApprover($role);

        if ($role === 'manager_admin' && $approverCode && (string) auth()->user()->emp_code === $approverCode) {
            $sequence = ((int) $order->approvals()->where('cycle', $order->cycle)->max('sequence')) + 1;
            $this->addApproval($order, $sequence, $role, 'portal', $approverCode);
            $combinedApproval = $order->approvals()->where('cycle', $order->cycle)->where('sequence', $sequence)->firstOrFail();
            $combinedApproval->update([
                'status' => 'approved',
                'decided_by' => $approverCode,
                'remarks' => 'Manager Admin approval combined with the HOD in-house recommendation.',
                'decided_at' => now(),
            ]);
            $this->advance($order);
            return;
        }

        $this->startApprovalChain($order, [$role]);
        $order->update(['status' => 'pending_approval', 'current_step' => 'approval']);
    }

    private function configuredApprover(string $role): ?string
    {
        $approvers = array_map('strval', config('work_orders.approvers.'.$role, []));
        return $approvers[0] ?? null;
    }

    private function addApproval(WorkOrder $order, int $sequence, string $role, string $type, ?string $approver = null, ?int $cycle = null): void
    {
        WorkOrderApproval::create(['work_order_id' => $order->id, 'cycle' => $cycle ?? ((int) $order->cycle ?: 1), 'sequence' => $sequence, 'role' => $role, 'approval_type' => $type, 'approver_id' => $approver]);
    }

    private function currentApproval(WorkOrder $order): ?WorkOrderApproval
    {
        return $order->approvals()->where('cycle', $order->cycle)->where('status', 'pending')->orderBy('sequence')->first();
    }

    private function advance(WorkOrder $order): void
    {
        $next = $this->currentApproval($order);
        if ($next) {
            $order->update(['current_step' => $next->approval_type === 'physical' ? 'physical_approval' : 'approval', 'status' => 'pending_approval']);
            return;
        }
        if ($order->execution_mode === 'in_house' || $order->work_type === 'in_house') {
            $order->update(['current_step' => 'completion', 'status' => 'in_progress']);
        } else {
            $order->update(['current_step' => 'completion', 'status' => 'in_progress']);
        }
    }

    private function outsourcedChain(WorkOrder $order): array
    {
        $a = (float) $order->provisional_amount;
        if ($order->operating_unit === 'GBH') {
            return $a <= 100000 ? ['DGM', 'COO', 'finance'] : ($a <= 300000 ? ['DGM', 'COO', 'finance', 'ED'] : ['DGM', 'COO', 'finance', 'ED', 'DMD']);
        }
        return $a <= 25000 ? ['manager_admin', 'finance'] : ($a <= 50000 ? ['COO', 'finance'] : ($a <= 300000 ? ['COO', 'finance', 'ED'] : ['COO', 'finance', 'ED', 'DMD']));
    }

    private function adminChain(WorkOrder $order): array
    {
        $amount = (float) $order->provisional_amount;
        return match ($order->admin_category) {
            'vehicle_maintenance' => $amount <= 15000 ? ['manager_admin', 'finance', 'COO'] : ($amount <= 100000 ? ['manager_admin', 'finance', 'COO'] : ($amount <= 300000 ? ['manager_admin', 'finance', 'COO', 'ED'] : ($amount <= 500000 ? ['manager_admin', 'finance', 'COO', 'ED', 'DMD'] : ['manager_admin', 'finance', 'COO', 'ED', 'DMD', 'MT']))),
            'gbh_heavy_vehicle_maintenance' => $amount <= 50000 ? ['manager_admin', 'finance', 'DGM'] : ($amount <= 200000 ? ['manager_admin', 'finance', 'DGM', 'COO'] : ($amount <= 300000 ? ['manager_admin', 'finance', 'DGM', 'COO', 'ED'] : ($amount <= 500000 ? ['manager_admin', 'finance', 'DGM', 'COO', 'ED', 'DMD'] : ['manager_admin', 'finance', 'DGM', 'COO', 'ED', 'DMD', 'MT']))),
            'employee_allotted_vehicle' => ['manager_admin', 'finance', 'ED'],
            'horticulture' => $amount <= 30000 ? ['manager_admin', 'finance'] : ($amount <= 100000 ? ['manager_admin', 'finance', 'COO'] : ($amount <= 500000 ? ['manager_admin', 'finance', 'COO', 'ED'] : ['manager_admin', 'finance', 'COO', 'ED', 'DMD'])),
            default => [],
        };
    }

    private function rolesFor(User $user): array
    {
        $roles = [];
        if ($user->isAccountsOfficer()) $roles[] = 'finance';
        foreach (['manager_admin', 'COO', 'DGM', 'ED', 'DMD', 'MT'] as $role) {
            if (in_array((string) $user->emp_code, array_map('strval', config('work_orders.approvers.'.$role, [])), true)) $roles[] = $role;
        }
        if ($user->isBoss()) $roles[] = 'service_hod';
        return $roles;
    }

    private function isCurrentApprover(WorkOrder $order, User $user): bool
    {
        $approval = $this->currentApproval($order);
        if (!$approval || $approval->approval_type !== 'portal') return false;
        if ($approval->approver_id) return (string) $approval->approver_id === (string) $user->emp_code;
        if ($approval->role === 'service_hod') return (string) $user->dept_code === (string) $order->service_department && $user->isBoss();
        return in_array($approval->role, $this->rolesFor($user), true);
    }

    private function canActOn(WorkOrder $order, User $user): bool
    {
        return $this->isCurrentApprover($order, $user) || ($this->currentApproval($order)?->approval_type === 'physical' && (string) $order->requester_id === (string) $user->emp_code);
    }

    private function hasParticipated(WorkOrder $order, User $user): bool
    {
        $employeeCode = (string) $user->emp_code;

        return $order->approvals()
            ->where(function ($query) use ($employeeCode) {
                $query->where('decided_by', $employeeCode)->orWhere('approver_id', $employeeCode);
            })
            ->exists()
            || $order->files()->where('uploaded_by', $employeeCode)->exists();
    }

    private function canViewOrder(WorkOrder $order, User $user): bool
    {
        return (string) $order->requester_id === (string) $user->emp_code
            || $this->canActOn($order, $user)
            || $this->hasParticipated($order, $user)
            || $this->isCommercial($user)
            || $this->canComplete($order, $user);
    }

    private function redirectWithActionError(WorkOrder $order, User $user, string $message)
    {
        if ($this->canViewOrder($order, $user)) {
            return redirect()->route('work-orders.show', $order)->with('error', $message);
        }

        return redirect()->route('work-orders.index')->with('error', $message);
    }

    private function isCommercial(User $user): bool { return $user->isCommercialOfficer(); }
    private function notifyCommercial(WorkOrder $order, string $message): void
    {
        User::whereIn('emp_code', ['1209', '239', '1078'])->get()
            ->each(fn (User $user) => $user->notify(new WorkOrderUpdateNotification($order->id, $message)));
    }

    private function canComplete(WorkOrder $order, User $user): bool
    {
        return $order->current_step === 'completion' && ($this->isCommercial($user) || $user->isAdmin() || (string) $order->service_department === (string) $user->dept_code && $user->isBoss());
    }

    private function hodForDepartment(string $department): ?string
    {
        $configuredHod = config('work_orders.department_hods.'.$department);
        if ($configuredHod) {
            return (string) $configuredHod;
        }

        $employeeCodes = User::where('dept_code', $department)->pluck('emp_code')->map(fn ($code) => (string) $code)->all();
        return LeaveAuth::where('type', 'A')->whereIn('emp_code_l', $employeeCodes)->value('emp_code_a');
    }

    private function isAdminDepartment(string $department): bool
    {
        $item = Department::where('dept_code', $department)->first();
        $name = strtolower((string) ($item->dept_desc ?? ''));
        return str_contains($name, 'admin');
    }
}
