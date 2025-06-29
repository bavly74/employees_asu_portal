@extends('layouts.master')
@section('title')
Alumni Profiles
@endsection
@section('css')

<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<style>
    .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
    color: #fff;
    background-color:#354b9f !important;
}
</style>
@endsection

@section('content')
    <div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
        <div class="breadcrumbs-inner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="page-title">View Profile</h1>
                        <ul>
                            <li>
                                <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                            </li>
                            <li>View Profile</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
                <div class="col-3">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button  class="nav-link active" id="v-pills-home-tab" data-toggle="pill" data-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">Personal Information</button>
                        <button class="nav-link" id="v-pills-profile-tab" data-toggle="pill" data-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Working Experience</button>
                        <button class="nav-link" id="v-pills-education-tab" data-toggle="pill" data-target="#v-pills-education" type="button" role="tab" aria-controls="v-pills-education" aria-selected="false">Education</button>

                    </div>
                </div>
                <div class="col-9">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                <div class="row">
                                    {{-- الصورة --}}
                                    <div class="col-md-4 text-center">
                                        <img src="{{ asset( 'storage/' . $data->profile_pic )  }}" alt="الصورة الشخصية" class="img-fluid rounded-circle mb-3" style="max-width: 200px;">
                                    </div>
                                    {{-- المعلومات --}}
                                    <div class="col-md-8">
                                        <h4>Personal Info</h4>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th>Name :</th>
                                                <td>{{ $data->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email:</th>
                                                <td>{{ $data->user->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>Graduation Year:</th>
                                                <td>{{ $data->graduation_year }}</td>
                                            </tr>
                                            <tr>
                                                <th>Faculty:</th>
                                                <td>{{ $data->faculty->name_ar ?? 'غير محددة' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                            <table class="table table-bordered">
                                <thead>
                                    <th>Organization</th>
                                    <th>Job Title</th>
                                    <th>Job Description</th>
                                    <th>From</th>
                                    <th>To</th>

                                </thead>

                                <tbody>
                                    @forelse($data->workingExperiences as $exp)
                                     <tr>
                                        <td>{{ $exp->organization }}</td>
                                        <td>{{ $exp->job_title }}</td>
                                        <td>{{ $exp->job_description }}</td>
                                        <td>{{ $exp->from }}</td>
                                        <td>{{ $exp->to }}</td>

                                     </tr>
                                     @empty
                                         <td>No Working Experiences</td>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>


                        <div class="tab-pane fade" id="v-pills-education" role="tabpanel" aria-labelledby="v-pills-education-tab">
                            <table class="table table-bordered">
                                <thead>
                                    <th>Organization</th>
                                    <th>Field</th>
                                    <th>From</th>
                                    <th>To</th>

                                </thead>

                                <tbody>
                                    @forelse($data->Education as $education)
                                     <tr>
                                        <td>{{ $education->organization }}</td>
                                        <td>{{ $education->field }}</td>
                                        <td>{{ $education->from }}</td>
                                        <td>{{ $education->to }}</td>

                                     </tr>
                                     @empty
                                         <td>No Education</td>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
        
        </div>
    </div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
@endsection