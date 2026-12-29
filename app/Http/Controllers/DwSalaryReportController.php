<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DwSalaryReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->query('from_date', Carbon::today()->startOfMonth()->toDateString());
        $toDate = $request->query('to_date', Carbon::today()->toDateString());
        $rows = collect();

        if ($request->hasAny(['from_date', 'to_date'])) {
            $validated = $request->validate([
                'from_date' => ['required', 'date_format:Y-m-d'],
                'to_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            ]);
            $fromDate = $validated['from_date'];
            $toDate = $validated['to_date'];

            $detailSql = file_get_contents(resource_path('sql/dw_salary_detail.sql'));
            $detailSql = preg_replace('/ORDER\s+BY\s+Q\.AT_DATE\s*,\s*Q\.EMP_CODE\s*;?\s*$/i', '', trim($detailSql));
            $detailSql = str_replace(
                [':P_FROMDATE', ':P_TODATE'],
                ["TO_DATE(:P_FROMDATE, 'YYYY-MM-DD')", "TO_DATE(:P_TODATE, 'YYYY-MM-DD')"],
                $detailSql
            );

            $sql = "SELECT EMP_CODE, MAX(NAME) EMPLOYEE_NAME, MAX(DESG_DESC) DESIGNATION,
                           MAX(DEPT_DESC) DEPARTMENT, SUM(NVL(DAILY_WORKING, 0)) WORKING_DAYS,
                           MAX(EMP_SAL) MONTHLY_SALARY, SUM(NVL(LESS_MINUTES, 0)) LATE_EARLY_MINUTES,
                           MAX(NVL(TOTAL_DEDUCTION, 0)) DEDUCTION_DAYS,
                           SUM(NVL(DAILY_WORKING, 0)) - MAX(NVL(TOTAL_DEDUCTION, 0)) NET_WORKING_DAYS
                      FROM ({$detailSql}) DW_ROWS
                     GROUP BY EMP_CODE
                     ORDER BY EMP_CODE";

            $rows = collect(DB::select($sql, ['P_FROMDATE' => $fromDate, 'P_TODATE' => $toDate]));
        }

        return view('reports.dw-salary', compact('rows', 'fromDate', 'toDate'));
    }
}
