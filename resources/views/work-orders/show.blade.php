@extends('layouts.app')
@push('styles')
.print-sheet { display: none; }
@media print {
    @page { size: A4 portrait; margin: 12mm; }
    body { background: #fff !important; color: #000 !important; font-family: Arial, sans-serif; }
    #wrapper { display: block !important; }
    #accordionSidebar, .topbar, footer, .scroll-to-top, .screen-work-order { display: none !important; }
    #content-wrapper { width: 100% !important; margin: 0 !important; }
    #content { padding: 0 !important; }
    .print-sheet { display: block !important; width: 100%; font-size: 11pt; }
    .print-sheet h1 { font-size: 17pt; text-align: center; margin: 16mm 0 12mm; letter-spacing: .4px; }
    .print-sheet .print-date { text-align: right; margin-bottom: 10mm; }
    .print-sheet table { width: 100%; border-collapse: collapse; }
    .print-sheet th, .print-sheet td { border: 1px solid #555; padding: 6px 8px; vertical-align: top; }
    .print-sheet th { text-align: left; white-space: nowrap; }
    .print-sheet .plain-table td { border: 0; padding: 5mm 3mm; text-align: center; vertical-align: bottom; }
    .print-sheet .signature-line { display: block; border-top: 1px solid #333; padding-top: 5px; margin-top: 12mm; }
    .print-sheet .section-title { font-weight: bold; margin: 10mm 0 3mm; }
    .print-sheet .description-cell { min-height: 28mm; }
    .print-sheet .small { font-size: 9pt; }
    .print-sheet tr { break-inside: avoid; }
}
@endpush
@section('content')
@php
    $printTargetDate = $workOrder->target_completion_date ?? $workOrder->tentative_target_date;
    $printServiceType = $workOrder->execution_mode
        ? ucfirst(str_replace('_', ' ', $workOrder->execution_mode))
        : ($workOrder->work_type === 'admin_dop' ? 'Outsource' : 'Pending assessment');
@endphp
<div class="print-sheet">
    <h1>SERVICE WORK ORDER</h1>
    <div class="print-date"><strong>Work Order No.:</strong> WO-{{ str_pad($workOrder->id, 6, '0', STR_PAD_LEFT) }} &nbsp;&nbsp; <strong>Date:</strong> {{ $workOrder->created_at?->format('d/m/Y') ?? '—' }}</div>
    <table>
        <tbody>
            <tr><th>Initiated By</th><td>{{ $workOrder->requester->name ?? $workOrder->requester_id }}</td><th>Deptt.</th><td>{{ $workOrder->requester->department->dept_desc ?? $workOrder->requester_department }}</td></tr>
            <tr><th>Designation</th><td>{{ $workOrder->requester->designation->desg_desc ?? '—' }}</td><th>Employee Code</th><td>{{ $workOrder->requester_id }}</td></tr>
            <tr><th>Addressed to</th><td>{{ $workOrder->service_type ?? 'Relevant Department' }}</td><th>Deptt.</th><td>{{ $workOrder->serviceDepartment->dept_desc ?? $workOrder->service_department }}</td></tr>
            <tr><th>Start Date</th><td>{{ $workOrder->created_at?->format('d/m/Y') ?? '—' }}</td><th>Target Date</th><td>{{ $printTargetDate?->format('d/m/Y') ?? '—' }}</td></tr>
            <tr><th>Service/Work Location</th><td colspan="3">{{ $workOrder->operating_unit }}</td></tr>
            <tr><th>Service Type</th><td colspan="3">{{ $printServiceType }}</td></tr>
            <tr><th>Vendor Name</th><td colspan="3">{{ $workOrder->vendor_name ?? '—' }}</td></tr>
            <tr><td colspan="4" class="description-cell"><strong>Description:</strong><br>• {{ $workOrder->description }}@if($workOrder->justification)<br><br><strong>Justification:</strong><br>{{ $workOrder->justification }}@endif</td></tr>
        </tbody>
    </table>
    <p><strong>Estimate Cost:</strong> {{ $workOrder->provisional_amount !== null ? 'PKR '.number_format((float) $workOrder->provisional_amount, 2) : 'Not yet estimated' }}</p>
    @if($workOrder->actual_amount !== null)<p><strong>Actual Cost:</strong> PKR {{ number_format((float) $workOrder->actual_amount, 2) }} &nbsp;&nbsp; <strong>Completed:</strong> {{ $workOrder->completed_on?->format('d/m/Y') ?? '—' }}</p>@endif
    <table class="plain-table">
        <tbody><tr>
            <td><span class="signature-line">User / Initiated By</span><strong>{{ $workOrder->requester->name ?? $workOrder->requester_id }}</strong></td>
            <td><span class="signature-line">Recommended By</span>Relevant Department HOD</td>
            <td><span class="signature-line">Approved By</span>{{ $workOrder->operating_unit === 'GBH' ? 'DGM / Applicable Authority' : 'Manager Admin / Applicable Authority' }}</td>
        </tr></tbody>
    </table>
    <div class="section-title">Approval Route</div>
    <table>
        <thead><tr><th>Authority</th><th>Type</th><th>Status</th><th>Date / Remarks</th></tr></thead>
        <tbody>
            @forelse($workOrder->approvals as $approval)
                <tr><td>{{ ucfirst(str_replace('_', ' ', $approval->role)) }}@if($approval->cycle > 1)<span class="small"> (Cycle {{ $approval->cycle }})</span>@endif</td><td>{{ ucfirst($approval->approval_type) }}</td><td>{{ ucfirst($approval->status) }}</td><td>{{ $approval->decided_at?->format('d/m/Y') ?? '—' }}@if($approval->remarks)<br>{{ $approval->remarks }}@endif</td></tr>
            @empty
                <tr><td colspan="4">No approval actions recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($workOrder->execution_remarks)<p><strong>Completion Remarks:</strong> {{ $workOrder->execution_remarks }}</p>@endif
</div>
<div class="container-fluid screen-work-order">
    <div class="d-flex justify-content-between mb-3"><div><h1 class="h3">Work Order WO-{{ str_pad($workOrder->id, 6, '0', STR_PAD_LEFT) }}</h1><span class="badge badge-info">{{ $workOrder->status_label }}</span> <span class="badge badge-secondary">{{ $workOrder->operating_unit }}</span> <span class="badge badge-warning">{{ ucfirst($workOrder->nature) }}</span></div><div class="no-print"><button type="button" class="btn btn-primary" onclick="window.print()">Print Work Order</button> <a class="btn btn-light" href="{{ route('work-orders.index') }}">Back to Work Orders</a></div></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if(in_array($workOrder->current_step, ['service_assessment', 'service_hod'], true))<div class="alert alert-info"><strong>Serviceability assessment pending.</strong> The service department HOD must determine whether the work is repairable and, if so, whether it will be done in-house or outsourced. Only the outsourced route goes to Commercial.</div>@endif
    <div class="row"><div class="col-lg-7"><div class="card shadow mb-4"><div class="card-header font-weight-bold">Request Details</div><div class="card-body">
        <dl class="row"><dt class="col-sm-4">Requester</dt><dd class="col-sm-8">{{ $workOrder->requester->name ?? $workOrder->requester_id }}</dd><dt class="col-sm-4">Service Department</dt><dd class="col-sm-8">{{ $workOrder->serviceDepartment->dept_desc ?? $workOrder->service_department }}</dd><dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $workOrder->service_type ?? ucfirst(str_replace('_', ' ', $workOrder->work_type)) }}</dd><dt class="col-sm-4">Created</dt><dd class="col-sm-8">{{ $workOrder->created_at?->format('d M Y H:i') }}</dd><dt class="col-sm-4">Description</dt><dd class="col-sm-8">{!! nl2br(e($workOrder->description)) !!}</dd><dt class="col-sm-4">Justification</dt><dd class="col-sm-8">{!! nl2br(e($workOrder->justification)) !!}</dd>
        @if($workOrder->repairability)<dt class="col-sm-4">HOD assessment</dt><dd class="col-sm-8">{{ $workOrder->repairability === 'repairable' ? 'Repairable / service available' : 'Not repairable / service unavailable' }}@if($workOrder->execution_mode) · {{ ucfirst(str_replace('_', ' ', $workOrder->execution_mode)) }}@endif</dd><dt class="col-sm-4">Assessment remarks</dt><dd class="col-sm-8">{{ $workOrder->assessment_remarks }}</dd>@endif
        @if($workOrder->provisional_amount)<dt class="col-sm-4">Initial estimate</dt><dd class="col-sm-8">PKR {{ number_format($workOrder->provisional_amount, 2) }}</dd><dt class="col-sm-4">Tentative target</dt><dd class="col-sm-8">{{ $workOrder->tentative_target_date?->format('d M Y') }}</dd>@endif
        @if($workOrder->vendor_name)<dt class="col-sm-4">Vendor</dt><dd class="col-sm-8">{{ $workOrder->vendor_name }}</dd>@endif
        @if($workOrder->target_completion_date)<dt class="col-sm-4">Tentative target completion</dt><dd class="col-sm-8">{{ $workOrder->target_completion_date?->format('d M Y') }}</dd>@endif
        @if($workOrder->actual_amount !== null)<dt class="col-sm-4">Actual repair cost</dt><dd class="col-sm-8">PKR {{ number_format($workOrder->actual_amount, 2) }}</dd>@endif
        @if($workOrder->execution_remarks)<dt class="col-sm-4">Completion remarks</dt><dd class="col-sm-8">{{ $workOrder->execution_remarks }}</dd><dt class="col-sm-4">Completed on</dt><dd class="col-sm-8">{{ $workOrder->completed_on?->format('d M Y') }}</dd>@endif
        </dl>
    </div></div>
    @if($workOrder->files->isNotEmpty())<div class="card shadow mb-4"><div class="card-header font-weight-bold">Attachments</div><ul class="list-group list-group-flush">@foreach($workOrder->files as $file)<li class="list-group-item"><a href="{{ route('work-orders.files.download', $file) }}">{{ $file->original_name }}</a> <small class="text-muted">({{ str_replace('_', ' ', $file->kind) }})</small></li>@endforeach</ul></div>@endif
    </div><div class="col-lg-5 work-order-actions">
    @if($current && $current->role === 'service_hod' && $canAct)<div class="card shadow mb-4"><div class="card-header font-weight-bold">HOD Serviceability and Route Assessment</div><div class="card-body"><p class="text-muted">Record whether the requested service is available, then select the execution route. Commercial is involved only for outsourced work.</p><form method="POST" action="{{ route('work-orders.decision', $workOrder) }}" id="hodAssessmentForm">@csrf<div class="form-group"><label>Is the work repairable or service available?</label><select class="form-control" name="repairability" id="repairability"><option value="">Choose assessment</option><option value="repairable">Yes</option><option value="not_repairable">No</option></select></div><div class="form-group" id="executionModeGroup"><label>Execution route</label><select class="form-control" name="execution_mode" id="executionMode"><option value="">Choose route</option><option value="in_house">In-house</option><option value="outsourced">Outsource</option></select></div><div class="form-group"><label>Remarks (required for recommend or reject)</label><textarea class="form-control" name="remarks" required rows="3"></textarea></div><button class="btn btn-success" name="decision" value="approved" id="recommendButton">Recommend</button> <button class="btn btn-danger" name="decision" value="rejected">Reject</button></form><script>const hodForm=document.getElementById('hodAssessmentForm'),repairability=document.getElementById('repairability'),modeGroup=document.getElementById('executionModeGroup'),executionMode=document.getElementById('executionMode'),recommendButton=document.getElementById('recommendButton'),canCombineManagerApproval=@json($canCombineManagerApproval);function updateMode(){const repairable=repairability.value==='repairable';modeGroup.style.display=repairable?'':'none';executionMode.required=repairable;executionMode.disabled=!repairable;recommendButton.textContent=canCombineManagerApproval&&repairable&&executionMode.value==='in_house'?'Recommend & HOD Approval':'Recommend';}repairability.addEventListener('change',updateMode);executionMode.addEventListener('change',updateMode);hodForm.querySelectorAll('[name="decision"]').forEach(button=>button.addEventListener('click',()=>{repairability.required=button.value==='approved';if(button.value==='rejected'){executionMode.required=false;executionMode.disabled=true;}}));updateMode();</script></div></div>@endif
    @if($canAct && $current && $current->role !== 'service_hod')<div class="card shadow mb-4"><div class="card-header font-weight-bold">{{ ucfirst(str_replace('_', ' ', $current->role)) }} Approval</div><div class="card-body"><form method="POST" action="{{ route('work-orders.decision', $workOrder) }}">@csrf<div class="form-group"><label>Remarks (optional)</label><textarea class="form-control" name="remarks" rows="3"></textarea></div><button class="btn btn-success" name="decision" value="approved">Approve</button> <button class="btn btn-danger" name="decision" value="rejected">Reject</button></form></div></div>@endif
    @if($workOrder->current_step === 'commercial_quote' && auth()->user()->isCommercialOfficer())<div class="card shadow mb-4"><div class="card-header font-weight-bold">Commercial: Initial Estimate</div><div class="card-body"><p>The estimate and tentative target date entered here determine the approval chain. After all approvals, the work order moves directly to In Progress.</p><form method="POST" action="{{ route('work-orders.commercial-quote', $workOrder) }}">@csrf<div class="form-group"><label>Provisional amount (PKR)</label><input class="form-control" type="number" min="0.01" step="0.01" name="provisional_amount" required></div><div class="form-group"><label>Tentative target date</label><input class="form-control" type="date" name="tentative_target_date" required></div><div class="form-group"><label>Vendor</label><input class="form-control" name="vendor_name" required></div><div class="form-group"><label>Remarks</label><textarea class="form-control" name="remarks"></textarea></div><button class="btn btn-primary">Send for approval</button></form></div></div>@endif
    @if($current && $current->approval_type === 'physical' && auth()->id() && (string)$workOrder->requester_id === (string)auth()->user()->emp_code)<div class="card shadow mb-4"><div class="card-header font-weight-bold">Upload Physical Approval Signatures</div><div class="card-body"><p>Upload one image containing all physical signatures required for this work order.</p><form method="POST" enctype="multipart/form-data" action="{{ route('work-orders.physical-approval', $workOrder) }}">@csrf<input class="form-control-file mb-3" type="file" name="evidence" accept="image/*" required><button class="btn btn-primary">Upload signed work order</button></form></div></div>@endif
    @if($workOrder->current_step === 'commercial_final' && auth()->user()->isCommercialOfficer())<div class="card shadow mb-4"><div class="card-header font-weight-bold">Vendor Setup for Existing Work Order</div><div class="card-body"><p>This work order was already waiting at the former Commercial processing step. Enter the vendor to move it forward; its original estimate and target date remain unchanged.</p><form method="POST" action="{{ route('work-orders.commercial-final', $workOrder) }}">@csrf<div class="form-group"><label>Vendor</label><input class="form-control" name="vendor_name" value="{{ $workOrder->vendor_name }}" required></div><div class="form-group"><label>Remarks</label><textarea class="form-control" name="remarks">{{ $workOrder->commercial_remarks }}</textarea></div><button class="btn btn-primary">Start Work</button></form></div></div>@endif
    @if($canComplete)<div class="card shadow mb-4"><div class="card-header font-weight-bold">Record Completion</div><div class="card-body"><form method="POST" enctype="multipart/form-data" action="{{ route('work-orders.complete', $workOrder) }}">@csrf<div class="form-group"><label>Completion date</label><input class="form-control" type="date" name="completed_on" required></div><div class="form-group"><label>Actual repair cost (PKR)</label><input class="form-control" type="number" min="0" step="0.01" name="actual_amount" required></div>@if(auth()->user()->isCommercialOfficer())<div class="form-group"><label>Final vendor (update if changed)</label><input class="form-control" name="vendor_name" value="{{ $workOrder->vendor_name }}"></div>@endif<div class="form-group"><label>Completion remarks</label><textarea class="form-control" name="execution_remarks" required></textarea></div><div class="form-group"><label>Completion evidence image (optional)</label><input class="form-control-file" type="file" name="evidence" accept="image/*"></div><button class="btn btn-primary">Submit Completion</button></form></div></div>@endif
    @if($workOrder->current_step === 'acknowledgement' && (string)$workOrder->requester_id === (string)auth()->user()->emp_code)<div class="card shadow mb-4"><div class="card-header font-weight-bold">Acknowledge Completion</div><div class="card-body"><p>Please acknowledge or reject completion by {{ $workOrder->acknowledgement_due_at?->format('d M Y H:i') }}. Rejection restarts review and requires remarks.</p><form method="POST" action="{{ route('work-orders.acknowledge', $workOrder) }}">@csrf<div class="form-group"><label>Remarks (required for rejection)</label><textarea class="form-control" name="remarks"></textarea></div><button class="btn btn-success" name="decision" value="acknowledged">Acknowledge</button> <button class="btn btn-danger" name="decision" value="rejected">Reject completion</button></form></div></div>@endif
    <div class="card shadow mb-4"><div class="card-header font-weight-bold">Approval History</div><div class="list-group list-group-flush">@forelse($workOrder->approvals as $approval)<div class="list-group-item"><div class="d-flex justify-content-between"><strong>{{ ucfirst(str_replace('_', ' ', $approval->role)) }}</strong><span class="badge badge-{{ $approval->status === 'approved' ? 'success' : ($approval->status === 'rejected' ? 'danger' : 'secondary') }}">{{ ucfirst($approval->status) }}</span></div><small class="text-muted">{{ ucfirst($approval->approval_type) }} approval · Cycle {{ $approval->cycle }}{{ $approval->decided_at ? ' · '.$approval->decided_at->format('d M Y H:i') : '' }}</small>@if($approval->remarks)<div class="mt-1">{{ $approval->remarks }}</div>@endif</div>@empty<div class="list-group-item text-muted">No approvals recorded yet.</div>@endforelse</div></div>
    </div></div>
</div>
@endsection
