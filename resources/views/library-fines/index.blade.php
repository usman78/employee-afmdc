@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Library Fine Acknowledgments</h1>
        <a href="{{ route('finance-reports') }}" class="btn btn-outline-secondary">Back to Finance Reports</a>
    </div>
    @if(session('success') && session('print_return_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Fine acknowledgment recorded.',
                    showCancelButton: true,
                    confirmButtonText: 'Print receipt',
                    cancelButtonText: 'Close'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.open(@json(route('library-fines.collections.pdf', ['return_id' => session('print_return_id')])), '_blank');
                    }
                });
            });
        </script>
    @elseif(session('error'))<div class="alert alert-warning">{{ session('error') }}</div>@endif
    @if(session('error'))<div class="alert alert-warning">{{ session('error') }}</div>@endif
    <form method="GET" class="form-inline mb-3">
        <label for="roll_number" class="mr-2">Student roll number</label>
        <input id="roll_number" type="text" name="roll_number" value="{{ $rollNumber }}" required class="form-control mr-2" placeholder="Enter roll number">
        <button class="btn btn-primary"><span class="fa fa-search"></span> Search</button>
    </form>
    @if($rollNumber && $returns->isEmpty())<div class="alert alert-info">No unpaid library fine record found for roll number {{ $rollNumber }}.</div>@endif
    @if($returns->isNotEmpty())<div class="table-responsive"><table class="table table-sm table-bordered table-striped">
        <thead><tr><th>Return ID</th><th>Student</th><th>Roll No.</th><th>Contact</th><th>Issue</th><th>Due</th><th>Returned</th><th>Overdue days</th><th>Fine breakdown</th><th>Total</th><th>Receipt</th><th>Acknowledgment</th></tr></thead>
        <tbody>
        @forelse($returns as $row)
            <tr><td>{{ $row->return_id }}</td><td>{{ $row->student_name }}<br><small>{{ $row->father_name }}</small></td><td>{{ $row->st_roll_no }}</td><td>{{ $row->contact_no }}</td><td>{{ dateFormat($row->issue_date) }}</td><td>{{ dateFormat($row->due_date) }}</td><td>{{ dateFormat($row->return_date) }}</td><td>{{ $row->overdue_days }}</td>
                <td>Overdue: {{ $row->overdue_fine }}<br>Duplicate card: {{ $row->duplicate_card_fine }}<br>Damaged/lost: {{ $row->damaged_lost_fine }}<br>Violation: {{ $row->violation_fine }}<br>Other: {{ $row->other_fine }}</td><td>{{ $row->total_amount }}</td><td>{{ $row->receipt_no }}<br>{{ $row->receipt_date }}</td>
                <td>@if($row->acknowledged_at)Acknowledged<br>{{ $row->acknowledged_by }}<br>{{ $row->acknowledged_at }}@else<form method="POST" action="{{ route('library-fines.acknowledge', $row->return_id) }}">@csrf<input type="hidden" name="roll_number" value="{{ $rollNumber }}"><button class="btn btn-sm btn-success">Acknowledge payment</button></form>@endif</td></tr>
        @endforeach
        </tbody>
    </table></div>
    @endif
</div>
@endsection
