<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title>AFMDC Employee Portal</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta content="AFMDC Employee Portal" name="description">
        <meta content="AFMDC, Employee Portal, Employee Management" name="keywords">

        <style>
            .portal-loader {
                position: fixed;
                inset: 0;
                z-index: 200000;
                display: grid;
                place-items: center;
                overflow: hidden;
                background: #f7f9ff;
                opacity: 1;
                visibility: visible;
                transition: opacity 420ms ease, visibility 420ms ease;
            }
            .portal-loader.is-hidden {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }
            .portal-loader::before,
            .portal-loader::after {
                content: "";
                position: absolute;
                width: min(72vw, 660px);
                aspect-ratio: 1;
                border: 1px solid rgba(151, 53, 148, .08);
                border-radius: 50%;
                animation: portal-orbit 18s linear infinite;
            }
            .portal-loader::after {
                width: min(54vw, 480px);
                border-color: rgba(33, 150, 243, .10);
                animation-direction: reverse;
                animation-duration: 24s;
            }
            .portal-loader__glow {
                position: absolute;
                width: min(64vw, 560px);
                aspect-ratio: 1;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(33, 150, 243, .10), rgba(151, 53, 148, .045) 42%, transparent 70%);
                animation: portal-breathe 2.8s ease-in-out infinite;
            }
            .portal-loader__content {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                animation: portal-arrive 650ms cubic-bezier(.2,.8,.2,1) both;
            }
            .portal-loader__mark {
                position: relative;
                display: grid;
                width: 108px;
                height: 108px;
                place-items: center;
                margin-bottom: 26px;
                border-radius: 30px;
                background: rgba(255,255,255,.88);
                box-shadow: 0 18px 50px rgba(39, 48, 83, .12), 0 2px 8px rgba(39, 48, 83, .05);
            }
            .portal-loader__mark::before {
                content: "";
                position: absolute;
                inset: -5px;
                border-radius: 34px;
                border: 2px solid transparent;
                border-top-color: #973594;
                border-right-color: #2196f3;
                animation: portal-spin 1.35s linear infinite;
            }
            .portal-loader__mark img {
                width: 70px;
                height: 70px;
                object-fit: contain;
            }
            .portal-loader__eyebrow {
                margin: 0 0 7px;
                color: #973594;
                font: 700 11px/1.4 Poppins, sans-serif;
                letter-spacing: .22em;
                text-transform: uppercase;
            }
            .portal-loader__title {
                margin: 0;
                color: #18233f;
                font: 600 clamp(21px, 3vw, 27px)/1.3 Poppins, sans-serif;
                letter-spacing: -.035em;
            }
            .portal-loader__message {
                margin: 9px 0 0;
                color: #71809b;
                font: 400 13px/1.5 Roboto, sans-serif;
                letter-spacing: .015em;
            }
            .portal-loader__track {
                width: 152px;
                height: 3px;
                margin-top: 27px;
                overflow: hidden;
                border-radius: 5px;
                background: #e6eaf2;
            }
            .portal-loader__track::after {
                content: "";
                display: block;
                width: 48%;
                height: 100%;
                border-radius: inherit;
                background: linear-gradient(90deg, #2196f3, #973594);
                animation: portal-progress 1.25s ease-in-out infinite;
            }
            @keyframes portal-spin { to { transform: rotate(360deg); } }
            @keyframes portal-orbit { to { transform: rotate(360deg); } }
            @keyframes portal-breathe { 50% { transform: scale(1.08); opacity: .7; } }
            @keyframes portal-arrive { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
            @keyframes portal-progress { 0% { transform: translateX(-110%); } 100% { transform: translateX(320%); } }
            @media (prefers-reduced-motion: reduce) {
                .portal-loader::before, .portal-loader::after, .portal-loader__glow,
                .portal-loader__mark::before, .portal-loader__content, .portal-loader__track::after {
                    animation: none;
                }
                .portal-loader { transition-duration: 1ms; }
            }
        </style>

        <!-- Favicons -->
        <link href="{{asset("/img/AFMDC-Logo.png")}}" rel="icon">

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com" rel="preconnect">
        <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

        <!-- Vendor CSS Files -->
        <link href="{{asset('vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{asset('vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="{{asset('css/main.css')}}" rel="stylesheet">
        @stack('cdn-styles')
        <!-- Main CSS File -->
        <style>
            .btn-primary {
                --bs-btn-bg: #2196f3;
            }
            .navmenu .dropdown.d-xl-none {
                display: inline-block;
            }
            .header .header-social-links .dropdown {
                display: inline-block;
            }
            .header .header-social-links .dropdown a.btn.dropdown-toggle {
                border: none;
            } 
            .navmenu a.dropdown-toggle {
                padding: 10px 0;
            }
            .navmenu .dropdown .btn.dropdown-toggle {
                border: none;
            }
            .navmenu .dropdown .dropdown-toggle::after {
                display: none;
            }
            span.position-absolute.top-0.start-100.translate-middle.badge.rounded-pill.bg-danger
            {
                font-size: x-small;
                transform: translate(-175%, -20%) !important;
            }
            .thick-underline {
                text-decoration-line: underline;
                text-decoration-thickness: 2px; /* Can also use 'from-font', 'auto', or specific units */
                text-decoration-color: #973594;
                text-underline-offset: 4px;
                color: #973594;
                font-weight: 600;
            }
            .thick-underline:hover {
                text-decoration-line: underline;
                text-decoration-thickness: 2px; /* Can also use 'from-font', 'auto', or specific units */
                text-decoration-color: #973594;
                text-underline-offset: 4px;
                color: #2196f3;
                font-weight: 600;
            }
            table.table thead tr th {
            /* color: #2196F3; */
            }
            .table thead {
                --bs-table-bg: #2196f3;
                --bs-table-color: #fff;
            }
            .header {
                background-color: #c0ddff;
            }
            .header::after {
                content: "";
                position: absolute;
                height: 3%;
                padding: 2px 0;
                width: 100%;
                background: #9C27B0;
                left: 50%;
                top: 0;
                translate: -50% -50%;
                z-index: -99999999999;
            }
            li.nav-item {
                margin-bottom: 0;
            }
            .header .header-social-links a:hover {
                color: #973594;
            }
            .header .header-social-links a
            {
                font-size: 16px;
            } 
            .section-title h2:after
            {
                background: #973594;
            }
            .accordion-body {
                background-color: aliceblue;
            }
            .sidebar-dark hr.sidebar-divider
            {
                border-top: 1px solid rgb(255 255 255 / 90%);
            }
            @media (max-width: 768px) {
                .table {
                display: block;
                width: 100%;
                overflow-x: auto;
                white-space: nowrap;
                }
                @media (max-width: 1199px) {
                    .navmenu a:hover, .navmenu .active, .navmenu .active:focus {
                        color: #973594;
                    }
                }
            }
            @media (min-width: 1200px) {
                .navmenu li:hover>a, .navmenu .active, .navmenu .active:focus {
                    color: #973594;
                }
                .navmenu>ul>li>a:before {
                background-color: #973594;
                }
                .navmenu a:hover:before, .navmenu li:hover>a:before, .navmenu .active:before {
                width: 100%;
                }
                .navmenu a, .navmenu a:focus {
                color: #353636;
                font-size: 15px;
                font-weight: 700;
                }
            }
            @stack('styles');
        </style>
    </head>
    <body id="page-top" class="index-page">
        <div class="portal-loader" id="portal-loader" role="status" aria-live="polite" aria-label="Loading AFMDC Employee Portal">
            <div class="portal-loader__glow" aria-hidden="true"></div>
            <div class="portal-loader__content">
                <div class="portal-loader__mark">
                    <img src="{{ asset('/img/AFMDC-Logo.png') }}" alt="AFMDC">
                </div>
                <p class="portal-loader__eyebrow">AFMDC Employee Portal</p>
                <h1 class="portal-loader__title">LOADING</h1>
                <p class="portal-loader__message">Preparing your workspace…</p>
                <div class="portal-loader__track" aria-hidden="true"></div>
            </div>
        </div>
        <div id="wrapper">
            <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
                {{-- Brand --}}
                <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home') }}">
                    <div class="sidebar-brand-icon">
                        <img style="width:40px;height:40px;" src="{{ asset('/img/AFMDC-Logo.png') }}" alt="AFMDC Logo">
                    </div>
                    <div class="sidebar-brand-text mx-1">AFMDC e-Portal</div>
                </a>
                <hr class="sidebar-divider my-0">
                {{-- Dashboard --}}
                <li @class(['nav-item', 'active' => request()->routeIs('home')])>
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <hr class="sidebar-divider">
                <div class="sidebar-heading">
                    Employee
                </div>
                {{-- Attendance --}}
                <li @class(['nav-item', 'active' => request()->routeIs('attendance')])>
                    <a class="nav-link" href="{{ route('attendance', $emp_code) }}">
                        <i class="fas fa-fw fa-calendar-check"></i>
                        <span>Attendance</span>
                    </a>
                </li>
                {{-- Leaves --}}
                <li @class([
                    'nav-item',
                    'active' => in_array(request()->route()->getName(), ['leaves', 'apply-leave-advance'])
                ])>
                    <a class="nav-link" href="{{ route('leaves', $emp_code) }}">
                        <i class="fas fa-fw fa-plane-departure"></i>
                        <span>Leaves</span>
                    </a>
                </li>
                {{-- Leave Approvals (Boss only) --}}
                @if(Auth::user()->isBoss())
                    <li @class(['nav-item', 'active' => request()->routeIs('leave-approvals')])>
                        <a class="nav-link" href="{{ route('leave-approvals', $emp_code) }}">
                            <i class="fas fa-fw fa-check-circle"></i>
                            <span>Leave Approvals</span>
                        </a>
                    </li>
                @endif
                {{-- Forms --}}
                <li @class(['nav-item', 'active' => in_array(request()->route()->getName(), ['exit-interview.create', 'advance-salary.create', 'advance-salary.store', 'advance-salary.hod-index', 'advance-salary.hod-show', 'advance-salary.hod-decision', 'overtime.create', 'overtime.store', 'overtime.hod-index', 'overtime.hod-show', 'overtime.hod-decision']) || request()->routeIs('work-orders.*')])>
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseForms">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>Forms</span>
                    </a>
                    <div id="collapseForms"
                        class="collapse {{ in_array(request()->route()->getName(), ['exit-interview.create', 'advance-salary.create', 'advance-salary.store', 'advance-salary.hod-index', 'advance-salary.hod-show', 'advance-salary.hod-decision', 'overtime.create', 'overtime.store', 'overtime.hod-index', 'overtime.hod-show', 'overtime.hod-decision']) || request()->routeIs('work-orders.*') ? 'show' : '' }}"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['exit-interview.create']) ? 'active' : '' }}" href="{{ route('exit-interview.create', $emp_code) }}">Exit Interview Form</a>
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['advance-salary.create', 'advance-salary.store']) ? 'active' : '' }}" href="{{ route('advance-salary.create', $emp_code) }}">Advance Salary</a>
                            <a class="collapse-item {{ request()->routeIs('work-orders.*') ? 'active' : '' }}" href="{{ route('work-orders.index') }}">Work Orders</a>
                            @if(app(App\Http\Controllers\OvertimeController::class)->canEmployeeApplyOvertime(Auth::user()))
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['overtime.create', 'overtime.store']) ? 'active' : '' }}" href="{{ route('overtime.create', $emp_code) }}">Overtime Application</a>
                            @endif
                            @if(Auth::user()->isBoss())
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['overtime.hod-index', 'overtime.hod-show', 'overtime.hod-decision']) ? 'active' : '' }}" href="{{ route('overtime.hod-index') }}">Overtime Approvals</a>
                            @endif
                        </div>
                    </div>
                </li>
                {{-- Reports --}}
                @php
                    $reportAccess = app(\App\Services\ReportAccessService::class);
                    $canViewHrReports = $reportAccess->allowedAny(Auth::user(), $reportAccess->groupKeys('HR'));
                    $canViewFinanceReports = $reportAccess->allowedAny(Auth::user(), $reportAccess->groupKeys('Finance'));
                    $canViewAuditReports = $reportAccess->allowedAny(Auth::user(), $reportAccess->groupKeys('Audit'));
                    $canViewAdminReports = $reportAccess->allowedAny(Auth::user(), $reportAccess->groupKeys('Admin'));
                @endphp
                <li @class([
                    'nav-item',
                    'active' => in_array(request()->route()->getName(), [
                        'hr-reports', 
                        'attendance-report',
                        'attendance-late-report',
                        'attendance-absent-report',
                        'attendance-present-report',
                        'manual-attendance-report',
                        'attendance-report-data',
                        'attendance-late-report-data',
                        'attendance-absent-report-data',
                        'attendance-present-report-data',
                        'manual-attendance-report-data',
                        'leave-report', 
                        'leave-report-data',
                        'advance-salary.report',
                        'advance-salary.hr-decision',
                        'overtime.report',
                        'overtime.eligibility-report',
                        'overtime.hr-decision',
                        'finance-reports',
                        'advance-salary.accounts-report',
                        'advance-salary.accounts-decision',
                        'overtime.finance-reports',
                        'overtime.finance-report',
                        'overtime.finance-decision',
                        'admissions', 
                        'inventory.reports',
                        'inventory',
                        'inventory.store_report',
                        'audit-reports.index',
                        'audit-reports.advance-salary',
                        'audit-reports.overtime',
                        'admin-reports.index',
                        'admin-reports.attendance-discrepancy'
                        ])
                ])>
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReports">
                        <i class="fas fa-fw fa-chart-line"></i>
                        <span>Reports</span>
                    </a>
                    <div id="collapseReports"
                        class="collapse {{ in_array(request()->route()->getName(), ['attendance-report', 'attendance-report-data','attendance-late-report','attendance-late-report-data','attendance-absent-report','attendance-absent-report-data','attendance-present-report','attendance-present-report-data','manual-attendance-report','manual-attendance-report-data','leave-report', 'advance-salary.report', 'advance-salary.hr-decision', 'overtime.report', 'overtime.eligibility-report', 'overtime.hr-decision', 'finance-reports', 'advance-salary.accounts-report', 'advance-salary.accounts-decision', 'overtime.finance-reports', 'overtime.finance-report', 'overtime.finance-decision', 'admissions', 'inventory.reports', 'inventory', 'inventory.store_report', 'exit-interview.report', 'exit-interview.show', 'audit-reports.index', 'audit-reports.advance-salary', 'audit-reports.overtime', 'admin-reports.index', 'admin-reports.attendance-discrepancy']) ? 'show' : '' }}"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            @if ($canViewHrReports)
                                <a class="collapse-item {{ in_array(request()->route()->getName(), [
                                'hr-reports', 
                                'attendance-report', 
                                'attendance-late-report', 
                                'attendance-absent-report',
                                'leave-report',
                                'leave-report-data', 
                                'attendance-report-data',
                                'attendance-present-report', 
                                'attendance-late-report-data', 
                                'attendance-absent-report-data', 
                                'attendance-present-report-data',
                                'manual-attendance-report',
                                'manual-attendance-report-data',
                                'advance-salary.report',
                                'advance-salary.hr-decision',
                                'exit-interview.report',
                                'overtime.report',
                                'overtime.eligibility-report',
                                'overtime.hr-decision']) ? 'active' : '' }}" href="{{ route('hr-reports') }}">HR Reports</a>
                            @endif
                            @if ($canViewFinanceReports)
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['finance-reports', 'advance-salary.accounts-report', 'advance-salary.accounts-decision', 'overtime.finance-report', 'overtime.finance-decision']) ? 'active' : '' }}" href="{{ route('finance-reports') }}">Finance Reports</a>
                            @endif
                            @if ($canViewAuditReports)
                                <a class="collapse-item {{ request()->routeIs('audit-reports.*') ? 'active' : '' }}" href="{{ route('audit-reports.index') }}">Audit Reports</a>
                            @endif
                            @if ($canViewAdminReports)
                                <a class="collapse-item {{ request()->routeIs('admin-reports.*') ? 'active' : '' }}" href="{{ route('admin-reports.index') }}">Admin Reports</a>
                            @endif
                            @if (! $canViewHrReports && $reportAccess->allowed(Auth::user(), 'leave'))
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['leave-report', 'leave-report-data']) ? 'active' : '' }}" href="{{ route('leave-report') }}">Leave Report</a>
                            @endif
                            @if (Auth::user()->isAllowedToSeeAdmissions())
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['admissions']) ? 'active' : '' }}" href="{{ route('admissions') }}">Admissions Report</a>
                            @endif
                            @if ($reportAccess->allowed(Auth::user(), 'inventory-reports'))
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['inventory.reports', 'inventory', 'inventory.store_report']) ? 'active' : '' }}" href="{{ route('inventory.reports') }}">Inventory Reports</a>
                            @endif
                            @if ($reportAccess->allowed(Auth::user(), 'store-report'))
                                <a class="collapse-item {{ in_array(request()->route()->getName(), ['inventory.store_report']) ? 'active' : '' }}" href="{{ route('inventory.store_report') }}">Store Report</a>
                            @endif
                        </div>
                    </div>
                </li>
                @if ($reportAccess->canManage(Auth::user()))
                    <li class="nav-item {{ request()->routeIs('report-access.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('report-access.index') }}">
                            <i class="fas fa-fw fa-user-shield"></i>
                            <span>Report Access</span>
                        </a>
                    </li>
                @endif
                {{-- Notices --}}
                @if(auth::user()->isHR())
                <li @class(['nav-item', 'active' => in_array(request()->route()->getName(), ['notices.index', 'notices.review', 'notices.create'])])>
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseNotices">
                        <i class="fas fa-fw fa-bullhorn"></i>
                        <span>Notice Board</span>
                    </a>
                    <div id="collapseNotices"
                        class="collapse {{ in_array(request()->route()->getName(), ['notices.index', 'notices.review', 'notices.create']) ? 'show' : '' }}"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['notices.create']) ? 'active' : '' }}" href="{{ route('notices.create') }}">Create Notice</a>
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['notices.index', 'notices.review']) ? 'active' : '' }}" href="{{ route('notices.index') }}">All Notices</a>
                        </div>
                    </div>
                </li>
                @endif
                {{-- Team (Boss only) --}}
                @if(Auth::user()->isBoss())
                    <li @class([
                        'nav-item',
                        'active' => in_array(request()->route()->getName(), ['team', 'attendance-filter'])
                    ])>
                        <a class="nav-link" href="{{ route('team', $emp_code) }}">
                            <i class="fas fa-fw fa-users"></i>
                            <span>Team</span>
                        </a>
                    </li>
                @endif
                <hr class="sidebar-divider">
                <div class="sidebar-heading">
                    Work
                </div>
                {{-- Task System --}}
                <li @class(['nav-item', 'active' => request()->routeIs('tasks','employee-tasks.index','employee-tasks.create','employee-tasks.show','employee-tasks.edit','meetings','assigned-tasks','sops')])>
                    <a class="nav-link" href="{{ route('employee-tasks.index') }}">
                        <i class="fas fa-fw fa-tasks"></i>
                        <span>Task System</span>
                    </a>
                </li>
                {{-- Meetings --}}
                <li @class([
                    'nav-item',
                    'active' => in_array(request()->route()->getName(), ['tasks','meetings','assigned-tasks','sops'])
                ])>
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMeetings">
                        <i class="fas fa-fw fa-calendar-alt"></i>
                        <span>Meetings</span>
                    </a>
                    <div id="collapseMeetings"
                        class="collapse {{ in_array(request()->route()->getName(), ['tasks','meetings','assigned-tasks','sops']) ? 'show' : '' }}"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['tasks']) ? 'active' : '' }}" href="{{ route('tasks') }}">Overview</a>
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['meetings']) ? 'active' : '' }}" href="{{ route('meetings') }}">Meetings</a>
                            <a class="collapse-item {{ in_array(request()->route()->getName(), ['sops']) ? 'active' : '' }}" href="{{ route('sops') }}">SOPs</a>
                        </div>
                    </div>
                </li>
                {{-- Timetable --}}
                @if(Auth::user()->isStudentAffairs())
                    <li @class([
                        'nav-item',
                        'active' => in_array(request()->route()->getName(), [
                            'timetables.index',
                            'timetables.show',
                            'timetables.new-timetable',
                            'timetables.create'
                        ])
                    ])>
                        <a class="nav-link" href="{{ route('timetables.index') }}">
                            <i class="fas fa-fw fa-clock"></i>
                            <span>Timetable</span>
                        </a>
                    </li>
                @endif
                {{-- Service Requests --}}
                <li @class([
                    'nav-item',
                    'active' => in_array(request()->route()->getName(), [
                        'service-requests.index',
                        'service-requests.show',
                        'service-requests.assign'
                    ])
                ])>
                    <a class="nav-link" href="{{ route('service-requests.index') }}">
                        <i class="fas fa-fw fa-tools"></i>
                        <span>Service Requests</span>
                    </a>
                </li>
                {{-- Jobs Bank --}}
                @if(Auth::user()->isHR())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('job-dashboard', $emp_code) }}" target="_blank">
                            <i class="fas fa-fw fa-briefcase"></i>
                            <span>Jobs Bank</span>
                        </a>
                    </li>
                @endif
                <hr class="sidebar-divider d-none d-md-block">
                {{-- Sidebar Toggle --}}
                <div class="text-center d-none d-md-inline">
                    <button class="rounded-circle border-0" id="sidebarToggle"></button>
                </div>
            </ul>
            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">
                <!-- Main Content -->
                <div id="content">
                    <!-- Topbar -->
                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                        <!-- Topbar Navbar -->
                        <ul class="navbar-nav ml-auto">
                            <!-- Nav Item - Alerts -->
                            <li class="nav-item dropdown no-arrow mx-1">
                                @php
                                    $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
                                    $unreadNotifications = auth()->user()->unreadNotifications()
                                        ->latest()
                                        ->limit(7)
                                        ->get();
                                @endphp
                                <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-bell fa-fw"></i>
                                    <!-- Counter - Alerts -->
                                    <span class="badge badge-danger badge-counter">{{ $unreadNotificationCount }}</span>
                                </a>
                                <!-- Dropdown - Alerts -->
                                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="alertsDropdown">
                                    <h6 class="dropdown-header">
                                        Alerts Center
                                    </h6>
                                    @if ($unreadNotificationCount > 0)
                                        @foreach ($unreadNotifications as $notification)
                                            <a class="dropdown-item d-flex align-items-center" href="{{ route('notifications.redirect', $notification->id) }}">
                                                <div class="mr-3">
                                                    <div class="icon-circle bg-primary">
                                                        <i class="fas fa-file-alt text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="small text-gray-500">{{ $notification->created_at->format('F j, Y, g:i a') }}</div>
                                                    <span class="font-weight-bold">{{ $notification->data['message'] }}</span>
                                                </div>
                                            </a>
                                        @endforeach
                                    @else
                                        <a class="dropdown-item text-center small text-gray-500" href="#">No new notifications</a>
                                    @endif
                                    {{-- <a class="dropdown-item d-flex align-items-center" href="#">
                                        <div class="mr-3">
                                            <div class="icon-circle bg-primary">
                                                <i class="fas fa-file-alt text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small text-gray-500">December 12, 2019</div>
                                            <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                        </div>
                                    </a> --}}
                                    {{-- <a class="dropdown-item d-flex align-items-center" href="#">
                                        <div class="mr-3">
                                            <div class="icon-circle bg-success">
                                                <i class="fas fa-donate text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small text-gray-500">December 7, 2019</div>
                                            $290.29 has been deposited into your account!
                                        </div>
                                    </a> --}}
                                    {{-- <a class="dropdown-item d-flex align-items-center" href="#">
                                        <div class="mr-3">
                                            <div class="icon-circle bg-warning">
                                                <i class="fas fa-exclamation-triangle text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small text-gray-500">December 2, 2019</div>
                                            Spending Alert: We've noticed unusually high spending for your account.
                                        </div>
                                    </a> --}}
                                    <a class="dropdown-item text-center small text-gray-500" href="{{ route('notifications.index') }}">Show All Alerts</a>
                                </div>
                            </li>
                            <div class="topbar-divider d-none d-sm-block"></div>
                            <!-- Nav Item - User Information -->
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ capitalizeWords($user_name) }}</span>
                                    <img class="img-profile rounded-circle"
                                        src="{{ asset('pictures') . '/' . getProfilePicName($emp_code) }}">
                                </a>
                                <!-- Dropdown - User Information -->
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="{{ route('my-profile') }}">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Profile
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('change-password') }}">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Change Password
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    style="cursor: pointer;" data-toggle="modal" data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </nav>
                    <!-- End of Topbar -->
                    <!-- Begin Page Content -->
                    <div class="container-fluid">
                        <main class="main">
                            <!-- Main Content Section -->
                            @yield('content')
                        </main>  
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- End of Main Content -->
                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; AFMDC 2026</span>
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->
            </div>
            <!-- End of Content Wrapper -->
        </div>
        <!-- Scroll Top -->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>
        <script src="{{asset('js/sweetalert2.all.min.js')}}"></script>
        <!-- SB Admin 2 JS Files -->
        <script src="{{ asset('sb/vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('sb/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core plugin JavaScript-->
        <script src="{{ asset('sb/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
        <!-- Custom scripts for all pages-->
        <script src="{{ asset('sb/js/sb-admin-2.min.js') }}"></script>
        <!-- SB Admin 2 JS Files End-->
        <!-- Date Range Picker -->
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        @stack('cdn-scripts')
        @if (session('pending_leave_approval_notice'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Notice for All Staff',
                        text: 'It is employee\'s responsibility to apply for leave/s within the effective month along with approval from HOD.',
                        confirmButtonText: 'I Understand',
                        confirmButtonColor: '#973594',
                    });
                });
            </script>
        @endif
        <script>
            (function () {
                var loader = document.getElementById('portal-loader');
                if (!loader) return;

                var revealPortal = function () {
                    window.setTimeout(function () {
                        loader.classList.add('is-hidden');
                        window.setTimeout(function () { loader.remove(); }, 500);
                    }, 350);
                };

                if (document.readyState === 'complete') {
                    revealPortal();
                } else {
                    window.addEventListener('load', revealPortal, { once: true });
                }
            }());

            $(function () {
                $('[data-toggle="tooltip"]').tooltip();
            })
            if ($(window).width() < 768) {
                $('#accordionSidebar').addClass('toggled');
            }
            @stack('scripts');
        </script>
    </body>
</html>
