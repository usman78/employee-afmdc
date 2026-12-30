@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Library Fine Dues Collection</h1>
        <a href="{{ route('finance-reports') }}" class="btn btn-outline-secondary">Back to Finance Reports</a>
    </div>
    <form method="GET" class="form-inline mb-3">
        <label class="mr-2" for="from">Acknowledged from</label><input class="form-control mr-2" id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        <label class="mr-2" for="to">to</label><input class="form-control mr-2" id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        <label class="mr-2" for="roll_number">Roll number</label><input class="form-control mr-2" id="roll_number" name="roll_number" value="{{ $filters['roll_number'] ?? '' }}">
        <button class="btn btn-primary mr-2">Filter</button>
        <a class="btn btn-danger" target="_blank" href="{{ route('library-fines.collections.pdf', request()->only(['from', 'to', 'roll_number'])) }}">Download filtered PDF</a>
    </form>
    <div class="alert alert-info">Total collected in filtered results: <strong>{{ number_format((float) $totalCollected, 2) }}</strong></div>
    <div class="table-responsive"><table class="table table-bordered table-striped table-sm">
        <thead><tr><th>Return ID</th><th>Student</th><th>Roll No.</th><th>Issue Date</th><th>Return Date</th><th>Overdue Days</th><th>Amount Collected</th><th>Receipt No.</th><th>Receipt Date</th><th>Acknowledged By</th><th>Acknowledged At</th></tr></thead>
        <tbody>@forelse($collections as $row)
            <tr><td>{{ $row->return_id }}</td><td>{{ $row->student_name }}<br><small>{{ $row->father_name }}</small></td><td>{{ $row->st_roll_no }}</td><td>{{ dateFormat($row->issue_date) }}</td><td>{{ dateFormat($row->return_date) }}</td><td>{{ $row->overdue_days }}</td><td>{{ number_format((float) $row->total_amount, 2) }}</td><td>{{ $row->receipt_no }}</td><td>{{ dateFormat($row->receipt_date) }}</td><td>{{ $row->acknowledged_by }}</td><td>{{ $row->acknowledged_at }}<br><a class="btn btn-sm btn-outline-danger mt-1" target="_blank" href="{{ route('library-fines.collections.pdf', array_merge(request()->only(['from', 'to', 'roll_number']), ['return_id' => $row->return_id])) }}">Record PDF</a></td></tr>
        @empty<tr><td colspan="11" class="text-center">No collected library fines found.</td></tr>@endforelse</tbody>
    </table></div>
    {{ $collections->links() }}
</div>
@endsection
