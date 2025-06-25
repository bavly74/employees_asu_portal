@extends('student::layouts.master')
@section('title','My Working Experiences')

@section('content')
<div class="container wrap-content" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">My Working Experiences</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <span>My Working Experiences</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>My Working Experiences</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <div class="container">

            <form method="POST" action="{{route('working-experience.store',['student'=>auth()->user()->student->id])}}">
                @csrf
                <div class="form-group">
                    <label for="organization">Organization</label>
                    <input type="text" name="organization" class="form-control"
                        required>
                </div>

                <div class="form-group">
                    <label for="job_title">Job Title</label>
                    <input type="text" name="job_title"  class="form-control"
                    required>
                </div>

                <div class="form-group">
                    <label for="job_description">Job Description</label>
                    <textarea name="job_description"  class="form-control" rows="4"></textarea>
                </div>

                <div class="form-group col-4">
                    <label for="from">From</label>
                    <input type="date" name="from"  class="form-control"
                        required>
                </div>

                <div class="form-group  col-4">
                    <label for="to">To</label>
                    <input type="date" name="to"  class="form-control"
                        >
                </div>

                <button type="submit" class="btn btn-primary">
                    Add
                </button>

            </form>


    </div>
</div>
@endsection