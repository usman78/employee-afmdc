<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#222}h1{font-size:18px;margin:0 0 8px}p{margin:3px 0 12px}.summary{margin:10px 0;padding:8px;background:#eee}table{width:100%;border-collapse:collapse}th,td{border:1px solid #777;padding:5px;text-align:left}th{background:#e8e8e8}.money{text-align:right}
</style></head><body>
<h1>Library Fine Dues Collection</h1>
<p>Generated: {{ now()->format('d M Y H:i') }}</p>
<p>Filters: @if(!empty($filters['from'])) From {{ $filters['from'] }} @endif @if(!empty($filters['to'])) To {{ $filters['to'] }} @endif @if(!empty($filters['roll_number'])) Roll number {{ $filters['roll_number'] }} @endif @if(!empty($filters['return_id'])) Return ID {{ $filters['return_id'] }} @endif</p>
<div class="summary">Records: {{ $collections->count() }} &nbsp; | &nbsp; Total collected: {{ number_format((float)$totalCollected, 2) }}</div>
<table><thead><tr><th>Return ID</th><th>Student</th><th>Roll No.</th><th>Issue Date</th><th>Return Date</th><th>Overdue Days</th><th>Amount</th><th>Receipt No.</th><th>Receipt Date</th><th>Acknowledged By</th><th>Acknowledged At</th></tr></thead><tbody>
@foreach($collections as $row)<tr><td>{{ $row->return_id }}</td><td>{{ $row->student_name }} {{ $row->father_name }}</td><td>{{ $row->st_roll_no }}</td><td>{{ $row->issue_date }}</td><td>{{ $row->return_date }}</td><td>{{ $row->overdue_days }}</td><td class="money">{{ number_format((float)$row->total_amount,2) }}</td><td>{{ $row->receipt_no }}</td><td>{{ $row->receipt_date }}</td><td>{{ $row->acknowledged_by }}</td><td>{{ $row->acknowledged_at }}</td></tr>@endforeach
</tbody></table></body></html>
