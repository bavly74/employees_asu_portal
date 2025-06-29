@extends('student::layouts.master')
@section('title','My Education')

@section('content')
<div class="container wrap-content" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">My Education</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <span>My Education</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>My Education</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->
    <div class="container">
        <a href="{{ route('education.create', ['student'=>auth()->user()->student->id]) }}" class="btn btn-success mb-3" style="background: rgb(53, 75, 159) !important">+ Add Working Experience</a>
        <table class="table">
            <thead>
                <tr>
                    <th>organization</th>
                    <th>Field</th>
                    <th>From</th>
                    <th>To</th>

                </tr>
            </thead>
            <tbody>
                @forelse($data as $education)
                    <tr>
                        <td>{{ $education->organization }}</td>
                        <td>{{ $education->field }}</td>
                        <td>{{ $education->from }} </td>
                        <td>{{ $education->to }} </td>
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