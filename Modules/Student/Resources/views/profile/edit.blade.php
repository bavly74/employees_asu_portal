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


    <!-- start: YOUR CONTENT HERE -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">

                    <form action="{{ route('student.update',['student'=>$student->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <fieldset class="w-full p-4 mx-auto">
                            <legend>
                                Add Event
                            </legend>
                            <div class="row">

                                <div class="form-group">
                                    <label>Name</label>
                                    <input class="form-control" type="text" name="name" required
                                        value="{{ $student->user->name }}">
                                    <x-has-error error="name" />
                                </div>


                                <div class="form-group">
                                    <label>Email</label>
                                    <input class="form-control" type="text" name="email" required
                                        value="{{ $student->user->email }}">
                                    <x-has-error error="email" />
                                </div>

                            </div>
                            <div class="row">

                                <div class="form-group">
                                    <label>National ID</label>
                                    <input class="form-control" type="number" name="national_id"   
                                        value="{{ $student->national_id }}" required>
                                    <x-has-error error="national_id" />
                                </div>


                                <div class="form-group">
                                    <label>Faculty</label>
                                    <select class="form-control" name="faculty" required>
                                         <option value="{{ $student->faculty->id }}">{{ $student->faculty->name }}</option>
                                        @foreach ($faculties as $faculty )
                                            
                                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-has-error error="faculty" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group">
                                    <label>Grade</label>
                                            <select name="grade" class="form-control">
                                                <option value="{{ $student->grade }}">{{ $student->grade }}</option>
                                                <option value="Excellent">Excellent</option>
                                                <option value="Very Good">Very Good</option>
                                                <option value="Good">Good</option>
                                                <option value="Fair">Fair</option>
                                            </select>
                                            @error('grade')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                </div>

                                <div class="form-group">
                                    <label>Field</label>
                                    <input class="form-control" type="text" name="field" 
                                        value="{{ $student->field }}">
                                            @error('field')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                </div>
                            </div>

                            <div class="row">

                                <div class="form-group">
                                    <label>Current Job</label>
                                    <input class="form-control" type="text" name="current_job" 
                                        value="{{ $student->current_job }}">
                                    <x-has-error error="current_job" />
                                </div>


                                <div class="form-group">
                                    <label>Organization</label>
                                    <input class="form-control" type="text" name="organization" 
                                        value="{{ $student->organization }}">
                                    <x-has-error error="organization" />
                                </div>

                            </div>

                            <div class="row">
                                <div class="form-group">
                                    <label>Graduation Year</label>
                                    <input class="form-control" type="number" name="graduation_year" 
                                        value="{{ $student->graduation_year }}" required>
                                    <x-has-error error="graduation_year" />
                                </div>

                            </div>

                            <div class="row">
                                <div class="form-group col-4">
                                    <label>National ID Image</label>
                                    <input type="file" name="national_id_pic" class="dropify" accept=".png,.jpeg,.jpg"><br>
                                    @if(isset($student->national_id_pic))<img src="{{ asset('storage/'.$student->national_id_pic) }}" style="width:100%;height:200px">@endif
                                    <x-has-error error="national_id_pic" />
                                </div>

                                <div class="form-group col-4">
                                    <label>Profile Image</label>
                                    <input type="file" name="profile_pic" class="dropify" accept=".png,.jpeg,.jpg"><br>
                                    @if(isset($student->profile_pic))<img src="{{ asset('storage/'.$student->profile_pic) }}" style="width:100%;height:400px">@endif
                                    <x-has-error error="profile_pic" />
                                </div>

                                <div class="form-group col-4">
                                    <label>CV</label>
                                    <input type="file" name="cv" class="dropify" accept=".pdf"><br>

                                     @if(isset($student->cv))<a href="{{  asset('storage/'.$student->cv)  }}" class="btn btn-primary">View CV </a>@endif
                                    <x-has-error error="cv" />
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary pull-right">
                                    Save <i class="fa fa-arrow-circle-right"></i>
                                </button>
                            </div>

                        </fieldset>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- end: YOUR CONTENT HERE -->
</div>

@endsection
