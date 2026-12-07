@extends('layouts.app')
@section('content')
<div class="container"><div class="card shadow mb-4"><div class="card-header"><h1 class="h4 mb-0">Create Work Order</h1></div><div class="card-body">
    <div class="alert alert-info">After submission, the relevant service department HOD assesses whether the work can be done and chooses in-house or outsourced execution. Only outsourced requests proceed to Commercial. Admin DOP service types follow their own approval workflow.</div>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('work-orders.store') }}">@csrf
        <div class="form-row">
            <div class="form-group col-md-6"><label>Service Department</label><select class="form-control" name="service_department" id="serviceDepartment" required><option value="">Select department</option>@foreach($departments as $department)<option value="{{ $department->dept_code }}" data-name="{{ $department->dept_desc }}" @selected(old('service_department') == $department->dept_code)>{{ $department->dept_desc }}</option>@endforeach</select></div>
            <div class="form-group col-md-6"><label>Nature</label><select class="form-control" name="nature" required><option value="normal">Normal</option><option value="urgent" @selected(old('nature') === 'urgent')>Urgent</option></select><small class="form-text text-muted">Urgent requests follow the same workflow and are flagged for Commercial.</small></div>
        </div>
        @if($isAdminDepartment)<div class="form-group" id="adminServices" style="display:none"><label>Administration Service</label><select class="form-control" name="service_type"><option value="">Select service</option><option value="vehicle_maintenance">College vehicle maintenance</option><option value="gbh_heavy_vehicle_maintenance">GBH heavy vehicle maintenance</option><option value="employee_allotted_vehicle">Employee allotted vehicle maintenance</option><option value="horticulture">Plants, clay pots, civil work, gardening and horticulture</option></select><small class="form-text text-muted">Admin DOP approval limits apply to these service types.</small></div>@endif
        <div class="form-group"><label>Detailed description of the job</label><textarea class="form-control" name="description" rows="4" required>{{ old('description') }}</textarea></div>
        <div class="form-group"><label>Work justification</label><textarea class="form-control" name="justification" rows="4" required>{{ old('justification') }}</textarea></div>
        <div class="d-flex justify-content-between"><a class="btn btn-light" href="{{ route('work-orders.index') }}">Cancel</a><button class="btn btn-primary">Submit Work Order</button></div>
    </form>
</div></div></div>
@if($isAdminDepartment)<script>
const deptSelect=document.getElementById('serviceDepartment'), adminServices=document.getElementById('adminServices');
function updateAdminService(){const isAdmin=(deptSelect.options[deptSelect.selectedIndex]?.dataset.name||'').toLowerCase().includes('admin');adminServices.style.display=isAdmin?'':'none';adminServices.querySelector('select').required=isAdmin;}
deptSelect.addEventListener('change',updateAdminService);updateAdminService();
</script>@endif
@endsection
