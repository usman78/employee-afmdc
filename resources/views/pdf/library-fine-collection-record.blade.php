<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222}h1{font-size:20px;margin:0 0 6px}.muted{color:#666;font-size:10px;margin-bottom:20px}.summary{padding:12px;background:#eee;margin-bottom:16px;font-size:14px}table{width:100%;border-collapse:collapse}td{border:1px solid #aaa;padding:9px;vertical-align:top}td:first-child{width:38%;font-weight:bold;background:#f4f4f4}.footer{margin-top:24px;font-size:10px;color:#555}
</style></head><body>
<h1>Library Fine Collection Receipt</h1>
<div class="muted">Generated {{ now()->format('d M Y H:i') }}</div>
@foreach($collections as $row)
<div class="summary">Amount collected: <strong>{{ number_format((float)$row->total_amount, 2) }}</strong></div>
<table>
<tr><td>Return ID</td><td>{{ $row->return_id }}</td></tr>
<tr><td>Student name</td><td>{{ $row->student_name }}</td></tr>
<tr><td>Father name</td><td>{{ $row->father_name }}</td></tr>
<tr><td>Roll number</td><td>{{ $row->st_roll_no }}</td></tr>
<tr><td>Issue date</td><td>{{ dateFormat($row->issue_date) }}</td></tr>
<tr><td>Return date</td><td>{{ dateFormat($row->return_date) }}</td></tr>
<tr><td>Overdue days</td><td>{{ $row->overdue_days }}</td></tr>
<tr><td>Amount collected</td><td>{{ number_format((float)$row->total_amount, 2) }}</td></tr>
<tr><td>Receipt number</td><td>{{ $row->receipt_no }}</td></tr>
<tr><td>Receipt date</td><td>{{ $row->receipt_date }}</td></tr>
<tr><td>Acknowledged by</td><td>{{ $row->acknowledged_by }}</td></tr>
<tr><td>Acknowledged at</td><td>{{ $row->acknowledged_at }}</td></tr>
</table>
<div class="footer">Library Fine Dues Collection</div>
@endforeach
</body></html>
