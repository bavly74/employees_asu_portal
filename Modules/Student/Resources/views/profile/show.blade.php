@extends('student::layouts.master')
@section('title','My Profile')

@section('content')
<div class="container wrap-content" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">My Profile</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <span>My Profile</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>My Profile</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <div class="container mt-5">
        <!-- <div class="p-4 shadow-lg card"> -->
            <div class="row" style="display:flex;justify-content:center">
                <!-- Profile Image -->
                <div class="mb-3 text-center col-md-3 mb-md-0">
                    <img src="{{ asset('storage/' . $student->profile_pic) }}"
                        alt="Profile Picture"
                        class="shadow img-fluid rounded-circle"
                        style="width: 100%; height: 100%; object-fit: cover;">
                        <strong>{{$student->user->name}}</strong>

                </div>

                <!-- Profile Info -->
                <div class="col-md-6">
                    <h4 class="mb-3 text-primary">Alumni Profile</h4>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Email: </strong> {{ $student->user->email }}</li>
                        <li class="list-group-item"><strong>National ID: </strong> {{ $student->national_id }}</li>
                        <li class="list-group-item"><strong>Faculty: </strong> {{ $student->faculty->name }}</li>
                        <li class="list-group-item"><strong>Grade: </strong> {{ $student->grade }}</li>
                        <li class="list-group-item"><strong>Field: </strong> {{ $student->field }}</li>

                        <li class="list-group-item"><strong>Graduation Year: </strong> {{ $student->graduation_year }}</li>
                        <li class="list-group-item"><strong>Current Job: </strong> {{ $student->current_job }}</li>
                        <li class="list-group-item"><strong>Organization: </strong> {{ $student->organization }}</li>
                    </ul>

                    <div class="mt-4">
                        @if(isset($student->national_id_pic))
                        <a href="{{ asset('storage/' . $student->national_id_pic) }}"
                        class="btn btn-primary me-2" target="_blank">
                        View National ID
                        </a>
                    
                        @endif

                        @if(isset($student->cv))
                        <a href="{{ asset('storage/' . $student->cv) }}"
                        class="ml-2 btn btn-primary" target="_blank">
                        View CV
                        </a>

                        @endif
                        
                        <a href="{{ route('student.edit',['student'=>auth()->user()->student->id]) }}"
                        class="ml-2 btn btn-primary" >
                            Edit Profile
                        </a>
                        
                        <a href="{{ route('student.updateProfileStatus') }}"
                        class="ml-2 btn {{ auth()->user()->student->is_profile_published == 0 ? "btn-primary" : "btn-warning" }} " >
                            {{ auth()->user()->student->is_profile_published == 0 ? "publish profile" : "unpublish profile" }}
                        </a>

                    </div>
                </div>
            <!-- </div> -->
        </div>
    </div>

</div>
@endsection
