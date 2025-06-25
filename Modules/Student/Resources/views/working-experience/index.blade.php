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
        <a href="{{ route('working-experience.create', ['student'=>auth()->user()->student->id]) }}" class="btn btn-success mb-3" style="background: rgb(53, 75, 159) !important">+ Add Working Experience</a>
        <table class="table">
            <thead>
                <tr>
                    <th>organization</th>
                    <th>Job Title</th>
                    <th>Job Description</th>
                    <th>From</th>
                    <th>To</th>

                </tr>
            </thead>
            <tbody>
                @forelse($working_experiences as $exp)
                    <tr>
                        <td>{{ $exp->organization }}</td>
                        <td>{{ $exp->job_title }}</td>
                        <td>{{ $exp->job_description }}</td>
                        <td>{{ $exp->from }} </td>
                        <td>{{ $exp->to }} </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No records</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection