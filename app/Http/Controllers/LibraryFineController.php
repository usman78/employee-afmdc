<?php

namespace App\Http\Controllers;

use App\Models\LibraryBookReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibraryFineController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureReportAccess();
        $rollNumber = $request->query('roll_number');
        if ($rollNumber !== null) {
            $request->validate(['roll_number' => ['required', 'string', 'max:50']]);
        }

        $returns = $rollNumber ? DB::table('mis.lib_book_return as r')
            ->join('mis.si_student as s', function ($join) {
                $join->on(DB::raw('UPPER(TRIM(r.member_id))'), '=', DB::raw('UPPER(TRIM(s.st_roll_no))'));
            })
            ->whereRaw('NVL(r.amount, 0) > 0')
            ->whereRaw("UPPER(TRIM(r.fine_status)) = 'UNPAID'")
            ->whereRaw('UPPER(TRIM(r.member_id)) = UPPER(TRIM(?))', [$rollNumber])
            ->orderByDesc('r.return_date')->orderByDesc('r.return_id')
            ->selectRaw("r.return_id, r.member_id, s.st_roll_no, s.student_id, s.st_name student_name,
                s.st_fname father_name, s.st_cell_no1 contact_no, r.issue_id, r.book_id, r.accession_id,
                r.issue_date, r.due_date, r.return_date, r.days overdue_days,
                NVL(r.retrun_over_due, 0) overdue_fine, NVL(r.duplicate_card, 0) duplicate_card_fine,
                NVL(r.damaged_lost, 0) damaged_lost_fine, NVL(r.violation_norms, 0) violation_fine,
                NVL(r.other_fine, 0) other_fine, NVL(r.amount, 0) total_amount,
                r.fine_status, r.status, r.receipt_no, r.receipt_date, r.account_rcvd,
                r.acknowledged_by, r.acknowledged_at")
            ->get() : collect();

        return view('library-fines.index', compact('returns', 'rollNumber'));
    }

    public function acknowledge(Request $request, string $returnId)
    {
        $this->ensureReportAccess();
        $request->validate(['roll_number' => ['required', 'string', 'max:50']]);
        $updated = LibraryBookReturn::where('return_id', $returnId)
            ->whereRaw('NVL(amount, 0) > 0')
            ->whereRaw("UPPER(TRIM(fine_status)) = 'UNPAID'")
            ->whereRaw('UPPER(TRIM(member_id)) = UPPER(TRIM(?))', [$request->roll_number])
            ->whereNull('acknowledged_at')
            ->update([
                'fine_status' => 'PAID',
                'acknowledged_by' => (string) $request->user()->emp_code,
                'acknowledged_at' => now(),
            ]);

        return redirect()->route('library-fines.index', ['roll_number' => $request->roll_number])
            ->with($updated ? 'success' : 'error', $updated ? 'Fine acknowledgment recorded.' : 'This fine was already acknowledged or is no longer eligible.');
    }

    private function ensureReportAccess(): void
    {
        abort_unless(app(\App\Services\ReportAccessService::class)->allowed(request()->user(), 'library-fines-finance'), 403);
    }
}
