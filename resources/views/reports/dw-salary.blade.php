@extends('layouts.app')

@push('styles')
<style>
    .dw-salary-table { min-width: 1080px; }
    .dw-salary-table th { vertical-align: middle; white-space: normal; }
    @media print {
        .no-print, nav, footer { display: none !important; }
        .container-fluid { width: 100%; padding: 0; }
        .card { border: 0 !important; box-shadow: none !important; }
        .table-responsive { overflow: visible; }
        .dw-salary-table { min-width: 0; font-size: 9px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">DW Salary Report</h3>
            <div class="text-muted">Daily wager attendance and salary summary</div>
        </div>
        <button type="button" class="btn btn-outline-secondary no-print" onclick="window.print()">
            <i class="fas fa-print mr-1"></i> Print
        </button>
    </div>

    <div class="card shadow-sm mb-3 no-print">
        <div class="card-body">
            <form method="GET" action="{{ route('dw-salary-report') }}" class="form-row align-items-end">
                <div class="form-group col-md-3 mb-md-0">
                    <label for="from_date">From date</label>
                    <input class="form-control" id="from_date" name="from_date" type="date" value="{{ $fromDate }}" required>
                </div>
                <div class="form-group col-md-3 mb-md-0">
                    <label for="to_date">To date</label>
                    <input class="form-control" id="to_date" name="to_date" type="date" value="{{ $toDate }}" required>
                </div>
                <div class="form-group col-md-3 mb-0">
                    <button class="btn btn-primary" type="submit">Generate report</button>
                </div>
            </form>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if(request()->hasAny(['from_date', 'to_date']))
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <strong>Period: {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}</strong>
                    <span class="text-muted">Employees: {{ $rows->count() }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-striped dw-salary-table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Employee Code</th>
                                <th>Employee Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th class="text-right">No. of Working Days</th>
                                <th class="text-right">Monthly Salary (Rs.)</th>
                                <th class="text-right">Total Late/Early Minutes</th>
                                <th class="text-right">Deduction (Days)</th>
                                <th class="text-right">Net Working Days</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                                <tr>
                                    <td>{{ $row->emp_code }}</td>
                                    <td>{{ trim($row->employee_name ?? '') }}</td>
                                    <td>{{ $row->designation ?? '' }}</td>
                                    <td>{{ $row->department ?? '' }}</td>
                                    <td class="text-right">{{ rtrim(rtrim(number_format((float) $row->working_days, 1), '0'), '.') }}</td>
                                    <td class="text-right">{{ number_format((float) $row->monthly_salary, 0) }}</td>
                                    <td class="text-right">{{ number_format((float) $row->late_early_minutes, 0) }}</td>
                                    <td class="text-right">{{ rtrim(rtrim(number_format((float) $row->deduction_days, 1), '0'), '.') }}</td>
                                    <td class="text-right">{{ rtrim(rtrim(number_format((float) $row->net_working_days, 1), '0'), '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center text-muted">No daily wager attendance found for this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
