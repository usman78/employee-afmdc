<?php

$emp = \App\Models\User::with(['department', 'designation'])
    ->where('emp_code', '1171')->first();

dump([
    'employee_found' => (bool) $emp,
    'name' => $emp?->name,
    'quit_stat' => $emp?->quit_stat,
    'overtime_allowed' => $emp?->over_time_allowed,
    'department' => $emp?->department?->dept_desc,
    'salary' => $emp ? \App\Models\Salary::basicSalaryFor($emp->emp_code) : null,
]);

$date = '2026-11-09';

$attendance = app(\App\Http\Controllers\AttendanceController::class)
    ->buildAttendanceData('1171', $date, $date);

dump([
    'attendance' => $attendance['attendance'] ?? [],
]);

$apps = \App\Models\OvertimeApplication::where('emp_code', '1171')
    ->whereDate('overtime_date', $date)
    ->get(['id', 'overtime_date', 'salary_month', 'status']);

dump(['overtime_applications' => $apps->toArray()]);

$leaveCredits = \App\Models\LeaveCredit::where('emp_code', '1171')
    ->where('leav_code', 4)
    ->whereDate('credit_date', $date)
    ->get();

dump(['leave_credits' => $leaveCredits->toArray()]);

$holiday = \App\Models\Holidays::whereDate('h_date', $date)->get();

dump(['holidays' => $holiday->toArray()]);