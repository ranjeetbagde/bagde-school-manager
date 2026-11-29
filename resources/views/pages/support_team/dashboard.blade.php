@extends('layouts.master')
@section('page_title', 'Dashboard - ' . Qs::getSystemName())
@section('content')

    {{-- Role Specific Entry Points --}}

    {{-- 1. SUPER ADMIN / ADMIN DASHBOARD --}}
    @if(Qs::userIsTeamSA() && isset($users))
       <div class="row">
           <div class="col-sm-6 col-xl-3">
               <div class="card card-body bg-blue-400 has-bg-image text-white">
                   <div class="media">
                       <div class="media-body">
                           <h3 class="mb-0">{{ $users->where('user_type', 'student')->count() }}</h3>
                           <span class="text-uppercase font-size-xs font-weight-bold">Total Students</span>
                       </div>
                       <div class="ml-3 align-self-center">
                           <i class="icon-users4 icon-3x opacity-75"></i>
                       </div>
                   </div>
               </div>
           </div>

           <div class="col-sm-6 col-xl-3">
               <div class="card card-body bg-danger-400 has-bg-image text-white">
                   <div class="media">
                       <div class="media-body">
                           <h3 class="mb-0">{{ $users->where('user_type', 'teacher')->count() }}</h3>
                           <span class="text-uppercase font-size-xs font-weight-bold">Total Teachers</span>
                       </div>
                       <div class="ml-3 align-self-center">
                           <i class="icon-users2 icon-3x opacity-75"></i>
                       </div>
                   </div>
               </div>
           </div>

           <div class="col-sm-6 col-xl-3">
               <div class="card card-body bg-success-400 has-bg-image text-white">
                   <div class="media">
                       <div class="mr-3 align-self-center">
                           <i class="icon-pointer icon-3x opacity-75"></i>
                       </div>
                       <div class="media-body text-right">
                           <h3 class="mb-0">{{ $users->where('user_type', 'admin')->count() }}</h3>
                           <span class="text-uppercase font-size-xs font-weight-bold">Administrators</span>
                       </div>
                   </div>
               </div>
           </div>

           <div class="col-sm-6 col-xl-3">
               <div class="card card-body bg-indigo-400 has-bg-image text-white">
                   <div class="media">
                       <div class="mr-3 align-self-center">
                           <i class="icon-user icon-3x opacity-75"></i>
                       </div>
                       <div class="media-body text-right">
                           <h3 class="mb-0">{{ $users->where('user_type', 'parent')->count() }}</h3>
                           <span class="text-uppercase font-size-xs font-weight-bold">Parents Registered</span>
                       </div>
                   </div>
               </div>
           </div>
       </div>

       {{-- Quick Administrative Actions --}}
       <div class="card mb-3">
           <div class="card-header header-elements-inline bg-white">
               <h6 class="card-title font-weight-bold text-dark"><i class="icon-grid mr-2 text-primary"></i> Administrative Quick Actions</h6>
           </div>
           <div class="card-body">
               <div class="row text-center">
                   <div class="col-md-3 col-6 mb-2">
                       <a href="{{ route('students.create') }}" class="btn btn-outline-primary btn-block py-2">
                           <i class="icon-user-plus d-block mb-1 font-size-lg"></i> Student Admission
                       </a>
                   </div>
                   <div class="col-md-3 col-6 mb-2">
                       <a href="{{ route('users.index') }}" class="btn btn-outline-info btn-block py-2">
                           <i class="icon-users d-block mb-1 font-size-lg"></i> Manage Users
                       </a>
                   </div>
                   <div class="col-md-3 col-6 mb-2">
                       <a href="{{ route('classes.index') }}" class="btn btn-outline-success btn-block py-2">
                           <i class="icon-graduation d-block mb-1 font-size-lg"></i> Classes &amp; Sections
                       </a>
                   </div>
                   <div class="col-md-3 col-6 mb-2">
                       @if(Qs::userIsSuperAdmin())
                           <a href="{{ route('settings') }}" class="btn btn-outline-danger btn-block py-2">
                               <i class="icon-gear d-block mb-1 font-size-lg"></i> School Settings
                           </a>
                       @else
                           <a href="{{ route('payments.index') }}" class="btn btn-outline-danger btn-block py-2">
                               <i class="icon-coins d-block mb-1 font-size-lg"></i> Financial Records
                           </a>
                       @endif
                   </div>
               </div>
           </div>
       </div>
    @endif

    {{-- 2. TEACHER DASHBOARD --}}
    @if(Qs::userIsTeacher())
       <div class="card bg-white border-left-3 border-left-danger mb-4 shadow-sm">
           <div class="card-body">
               <div class="d-flex align-items-center justify-content-between">
                   <div>
                       <h5 class="font-weight-bold text-dark mb-1">Welcome, {{ Auth::user()->name }}</h5>
                       <p class="text-muted mb-0">Teacher Workspace — Academic Session: <strong>{{ Qs::getCurrentSession() }}</strong></p>
                   </div>
                   <span class="badge badge-danger p-2 font-size-sm">Faculty Member</span>
               </div>
           </div>
       </div>

       <div class="row">
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-pencil7 icon-2x text-danger mb-2"></i>
                   <h6 class="font-weight-bold">Grade Students</h6>
                   <p class="text-muted font-size-sm">Enter and manage marks for your assigned subjects</p>
                   <a href="{{ route('marks.index') }}" class="btn btn-sm btn-danger">Enter Marks</a>
               </div>
           </div>
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-calendar3 icon-2x text-primary mb-2"></i>
                   <h6 class="font-weight-bold">My Timetable</h6>
                   <p class="text-muted font-size-sm">View routine, lecture hours, and assigned classes</p>
                   <a href="{{ route('tt.index') }}" class="btn btn-sm btn-primary">View Timetable</a>
               </div>
           </div>
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-users4 icon-2x text-success mb-2"></i>
                   <h6 class="font-weight-bold">Assigned Classes</h6>
                   <p class="text-muted font-size-sm">View and manage students in your assigned classes</p>
                   <a href="{{ route('classes.index') }}" class="btn btn-sm btn-success">View Classes</a>
               </div>
           </div>
       </div>
    @endif

    {{-- 3. ACCOUNTANT DASHBOARD --}}
    @if(Qs::userIsTeamAccount() && !Qs::userIsTeamSA())
       <div class="card bg-white border-left-3 border-left-success mb-4 shadow-sm">
           <div class="card-body">
               <div class="d-flex align-items-center justify-content-between">
                   <div>
                       <h5 class="font-weight-bold text-dark mb-1">Welcome, {{ Auth::user()->name }}</h5>
                       <p class="text-muted mb-0">Finance &amp; Accounts Portal — Currency: <strong>INR (₹)</strong></p>
                   </div>
                   <span class="badge badge-success p-2 font-size-sm">School Accountant</span>
               </div>
           </div>
       </div>

       <div class="row">
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-coins icon-2x text-success mb-2"></i>
                   <h6 class="font-weight-bold">Fee Collections</h6>
                   <p class="text-muted font-size-sm">Record student fee payments and issue receipts</p>
                   <a href="{{ route('payments.index') }}" class="btn btn-sm btn-success">Fee Management</a>
               </div>
           </div>
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-file-text icon-2x text-primary mb-2"></i>
                   <h6 class="font-weight-bold">Invoices &amp; Receipts</h6>
                   <p class="text-muted font-size-sm">Manage payment records and PDF receipts</p>
                   <a href="{{ route('payments.manage') }}" class="btn btn-sm btn-primary">Manage Invoices</a>
               </div>
           </div>
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-user-check icon-2x text-info mb-2"></i>
                   <h6 class="font-weight-bold">My Profile</h6>
                   <p class="text-muted font-size-sm">Update profile and account security settings</p>
                   <a href="{{ route('my_account') }}" class="btn btn-sm btn-info">My Account</a>
               </div>
           </div>
       </div>
    @endif

    {{-- 4. PARENT DASHBOARD --}}
    @if(Qs::userIsParent())
       <div class="card bg-white border-left-3 border-left-indigo mb-4 shadow-sm">
           <div class="card-body">
               <div class="d-flex align-items-center justify-content-between">
                   <div>
                       <h5 class="font-weight-bold text-dark mb-1">Welcome, {{ Auth::user()->name }}</h5>
                       <p class="text-muted mb-0">Parent Portal — Track your children's academic progress</p>
                   </div>
                   <span class="badge badge-indigo p-2 font-size-sm">Parent / Guardian</span>
               </div>
           </div>
       </div>

       <div class="row">
           <div class="col-md-6 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-users4 icon-2x text-indigo mb-2"></i>
                   <h6 class="font-weight-bold">My Children</h6>
                   <p class="text-muted font-size-sm">View connected student records, academic dossiers, and details</p>
                   <a href="{{ route('my_children') }}" class="btn btn-sm btn-indigo">View Children</a>
               </div>
           </div>
           <div class="col-md-6 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-file-check icon-2x text-success mb-2"></i>
                   <h6 class="font-weight-bold">Report Cards &amp; Performance</h6>
                   <p class="text-muted font-size-sm">Access official examination results and report cards</p>
                   <a href="{{ route('my_children') }}" class="btn btn-sm btn-success">View Performance</a>
               </div>
           </div>
       </div>
    @endif

    {{-- 5. STUDENT DASHBOARD --}}
    @if(Qs::userIsStudent())
       <div class="card bg-white border-left-3 border-left-blue mb-4 shadow-sm">
           <div class="card-body">
               <div class="d-flex align-items-center justify-content-between">
                   <div>
                       <h5 class="font-weight-bold text-dark mb-1">Welcome, {{ Auth::user()->name }}</h5>
                       <p class="text-muted mb-0">Student Academic Portal — Session: <strong>{{ Qs::getCurrentSession() }}</strong></p>
                   </div>
                   <span class="badge badge-primary p-2 font-size-sm">Enrolled Student</span>
               </div>
           </div>
       </div>

       <div class="row">
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-certificate icon-2x text-primary mb-2"></i>
                   <h6 class="font-weight-bold">Examination Results</h6>
                   <p class="text-muted font-size-sm">View your term marks, grades, and report card</p>
                   @if(isset($student_record) && $student_record)
                       <a href="{{ route('marks.year_selector', $student_record->user_id) }}" class="btn btn-sm btn-primary">My Results</a>
                   @else
                       <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary disabled">Profile Pending</a>
                   @endif
               </div>
           </div>
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-calendar3 icon-2x text-success mb-2"></i>
                   <h6 class="font-weight-bold">Class Timetable</h6>
                   <p class="text-muted font-size-sm">Check daily lecture routine and schedules</p>
                   <a href="{{ route('tt.index') }}" class="btn btn-sm btn-success">View Schedule</a>
               </div>
           </div>
           <div class="col-md-4 mb-3">
               <div class="card card-body border shadow-sm text-center">
                   <i class="icon-user-check icon-2x text-info mb-2"></i>
                   <h6 class="font-weight-bold">My Profile</h6>
                   <p class="text-muted font-size-sm">View personal details and update account password</p>
                   <a href="{{ route('my_account') }}" class="btn btn-sm btn-info">My Profile</a>
               </div>
           </div>
       </div>
    @endif

    {{-- Events Calendar Begins --}}
    <div class="card shadow-sm mt-3">
        <div class="card-header header-elements-inline bg-white">
            <h5 class="card-title font-weight-bold text-dark"><i class="icon-calendar52 mr-2 text-warning"></i> School Events Calendar</h5>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="fullcalendar-basic"></div>
        </div>
    </div>
    {{-- Events Calendar Ends --}}
@endsection
