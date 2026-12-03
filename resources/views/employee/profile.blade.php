@extends('layouts.app')

@section('content')
<style>
    .employee-profile { --profile-ink: #20233a; --profile-muted: #788097; --profile-accent: #973594; color: var(--profile-ink); }
    .employee-profile .profile-banner { position: relative; overflow: hidden; border-radius: 20px; padding: 2.25rem; color: #fff; background: linear-gradient(115deg, #35204b 0%, #713878 54%, #a94b87 100%); box-shadow: 0 16px 38px rgba(71, 39, 83, .18); }
    .employee-profile .profile-banner:after { content: ''; position: absolute; width: 290px; height: 290px; right: -75px; top: -155px; border: 1px solid rgba(255,255,255,.16); border-radius: 50%; box-shadow: 0 0 0 32px rgba(255,255,255,.045), 0 0 0 68px rgba(255,255,255,.035); }
    .employee-profile .avatar { width: 112px; height: 112px; object-fit: cover; border: 4px solid rgba(255,255,255,.75); box-shadow: 0 8px 24px rgba(22,12,28,.22); }
    .employee-profile .eyebrow { color: #f0d9ee; font-size: .76rem; letter-spacing: .13em; text-transform: uppercase; font-weight: 700; }
    .employee-profile .profile-card { height: 100%; padding: 1.5rem; border: 1px solid #ececf2; border-radius: 16px; background: #fff; box-shadow: 0 8px 24px rgba(37,32,56,.045); }
    .employee-profile .section-heading { font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem; }
    .employee-profile .detail { min-width: 0; padding: .95rem 0; border-bottom: 1px solid #f0f0f4; }
    .employee-profile .detail:last-child { border-bottom: 0; padding-bottom: 0; }
    .employee-profile .detail-label { color: var(--profile-muted); font-size: .78rem; margin-bottom: .25rem; }
    .employee-profile .detail-value { font-weight: 600; overflow-wrap: anywhere; }
    .employee-profile .code-pill { display: inline-block; padding: .38rem .7rem; border-radius: 999px; background: rgba(255,255,255,.15); font-size: .86rem; }
    @media (max-width: 575.98px) { .employee-profile .profile-banner { padding: 1.5rem; } .employee-profile .avatar { width: 88px; height: 88px; } }
</style>

@php
    $display = trim((string) $employee->name) !== '' ? capitalizeWords($employee->name) : 'Employee';
    $designation = $employee->designation->desg_short ?? $employee->designation->desg_desc ?? null;
    $department = $employee->department->dept_desc ?? null;
@endphp

<div class="container-fluid employee-profile py-3 py-md-4">
    <div class="profile-banner mb-4">
        <div class="row align-items-center position-relative" style="z-index:1">
            <div class="col-auto mb-3 mb-md-0">
                <img class="avatar rounded-circle" src="{{ asset('pictures/' . getProfilePicName($employee->emp_code)) }}" alt="{{ $display }}">
            </div>
            <div class="col">
                <div class="eyebrow mb-2">My profile</div>
                <h1 class="h2 text-white font-weight-bold mb-1">{{ $display }}</h1>
                <div class="mb-3">{{ $designation ? capitalizeWords($designation) : 'Designation not available' }}{{ $department ? ' · ' . capitalizeWords($department) : '' }}</div>
                <span class="code-pill"><i class="fas fa-id-badge mr-2" aria-hidden="true"></i>Employee {{ $employee->emp_code }}</span>
            </div>
            <div class="col-md-auto mt-3 mt-md-0">
                <a href="{{ route('change-password') }}" class="btn btn-light rounded-pill px-4"><i class="fas fa-lock mr-2" aria-hidden="true"></i>Change password</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <section class="profile-card" aria-labelledby="personal-details-heading">
                <h2 class="section-heading" id="personal-details-heading"><i class="fas fa-user-circle mr-2" style="color:#973594" aria-hidden="true"></i>Personal details</h2>
                <div class="row">
                    <div class="col-sm-6 detail"><div class="detail-label">Full name</div><div class="detail-value">{{ $display }}</div></div>
                    <div class="col-sm-6 detail"><div class="detail-label">Employee code</div><div class="detail-value">{{ $employee->emp_code }}</div></div>
                    <div class="col-sm-6 detail"><div class="detail-label">Phone</div><div class="detail-value">{{ $employee->phone ?: 'Not provided' }}</div></div>
                    <div class="col-sm-6 detail"><div class="detail-label">Email</div><div class="detail-value">{{ $employee->emp_email ? strtolower($employee->emp_email) : 'Not provided' }}</div></div>
                    <div class="col-sm-6 detail"><div class="detail-label">CNIC</div><div class="detail-value">{{ $employee->nic_num ?: 'Not provided' }}</div></div>
                    <div class="col-sm-6 detail"><div class="detail-label">City</div><div class="detail-value">{{ $employee->nic_iss_plc ? capitalizeWords($employee->nic_iss_plc) : 'Not provided' }}</div></div>
                </div>
            </section>
        </div>
        <div class="col-lg-5 mb-4">
            <section class="profile-card" aria-labelledby="work-details-heading">
                <h2 class="section-heading" id="work-details-heading"><i class="fas fa-briefcase mr-2" style="color:#973594" aria-hidden="true"></i>Work details</h2>
                <div class="detail"><div class="detail-label">Designation</div><div class="detail-value">{{ $designation ? capitalizeWords($designation) : 'Not provided' }}</div></div>
                <div class="detail"><div class="detail-label">Department</div><div class="detail-value">{{ $department ? capitalizeWords($department) : 'Not provided' }}</div></div>
                <div class="detail"><div class="detail-label">Date of joining</div><div class="detail-value">{{ $employee->join_date ? dateFormat($employee->join_date) : 'Not provided' }}</div></div>
                @if($employee->pmdc_no)
                    <div class="detail"><div class="detail-label">PMDC number</div><div class="detail-value">{{ $employee->pmdc_no }}</div></div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
