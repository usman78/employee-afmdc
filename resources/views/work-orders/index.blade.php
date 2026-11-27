@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">Work Orders</h1><p class="text-muted mb-0">Create a request or review work orders awaiting your action.</p></div>
        <a class="btn btn-primary" href="{{ route('work-orders.create') }}"><i class="fas fa-plus mr-1"></i> New Work Order</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($pending->isNotEmpty())
    <div class="card shadow mb-4"><div class="card-header font-weight-bold">Awaiting My Action</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Work Order</th><th>Requester</th><th>Department</th><th>Unit</th><th>Nature</th><th>Status</th></tr></thead><tbody>
        @foreach($pending as $order)<tr><td><a href="{{ route('work-orders.show', $order) }}">WO-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</a></td><td>{{ $order->requester->name ?? $order->requester_id }}</td><td>{{ $order->serviceDepartment->dept_desc ?? $order->service_department }}</td><td>{{ $order->operating_unit }}</td><td>{{ ucfirst($order->nature) }}</td><td>{{ $order->status_label }}</td></tr>@endforeach
    </tbody></table></div></div>
    @endif
    @if($isCommercial)
    <div class="card shadow mb-4"><div class="card-header font-weight-bold">Commercial Queue</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Work Order</th><th>Requester</th><th>Service Department</th><th>Unit</th><th>Nature</th><th>Action</th></tr></thead><tbody>
        @foreach($commercialOrders as $order)<tr><td><a href="{{ route('work-orders.show', $order) }}">WO-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</a></td><td>{{ $order->requester->name ?? $order->requester_id }}</td><td>{{ $order->serviceDepartment->dept_desc ?? $order->service_department }}</td><td>{{ $order->operating_unit }}</td><td>{{ ucfirst($order->nature) }}</td><td>{{ $order->current_step === 'commercial_quote' ? 'Enter initial estimate' : ($order->current_step === 'commercial_final' ? 'Complete vendor setup' : 'Record completion') }}</td></tr>@endforeach
        @if($commercialOrders->isEmpty())<tr><td colspan="6" class="text-center text-muted py-4">No work orders are awaiting Commercial. Requests appear here after HOD recommendation for outsourced work, or when an Admin DOP request is submitted for an estimate.</td></tr>@endif
    </tbody></table></div></div>
    @endif
    @if($completionOrders->isNotEmpty())
    <div class="card shadow mb-4"><div class="card-header font-weight-bold">In-house Work Awaiting Completion</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Work Order</th><th>Requester</th><th>Service Department</th><th>Unit</th><th>Nature</th><th>Action</th></tr></thead><tbody>
        @foreach($completionOrders as $order)<tr><td><a href="{{ route('work-orders.show', $order) }}">WO-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</a></td><td>{{ $order->requester->name ?? $order->requester_id }}</td><td>{{ $order->serviceDepartment->dept_desc ?? $order->service_department }}</td><td>{{ $order->operating_unit }}</td><td>{{ ucfirst($order->nature) }}</td><td>Record completion</td></tr>@endforeach
    </tbody></table></div></div>
    @endif
    <div class="card shadow"><div class="card-header font-weight-bold">My Work Orders</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Work Order</th><th>Service Department</th><th>Unit</th><th>Type</th><th>Nature</th><th>Status</th><th>Created</th></tr></thead><tbody>
        @forelse($myOrders as $order)<tr><td><a href="{{ route('work-orders.show', $order) }}">WO-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</a></td><td>{{ $order->serviceDepartment->dept_desc ?? $order->service_department }}</td><td>{{ $order->operating_unit }}</td><td>{{ $order->service_type ?? ucfirst(str_replace('_', ' ', $order->work_type)) }}</td><td>{{ ucfirst($order->nature) }}</td><td>{{ $order->status_label }}</td><td>{{ $order->created_at?->format('d M Y') }}</td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No work orders created yet.</td></tr>@endforelse
    </tbody></table></div></div>
</div>
@endsection
