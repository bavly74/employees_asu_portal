@extends('basicdata::layouts.master')
@section('title' , 'View Statistics')
@section('css')
<link rel="stylesheet" href="https://unpkg.com/multiple-select@1.5.2/dist/multiple-select.min.css">
@endsection
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">View Statisitcs</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>View Statisitcs</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>View Statisitcs</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('stats.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="form-group col-lg-6">
                            <label>Units</label>
                            <input type="number" min="0" class="form-control" name="units" value="{{ $stats->units }}">
                            <x-has-error error="units" />
                        </div>
                        <div class="form-group col-lg-6">
                            <label>Events</label>
                            <input type="number" min="0" class="form-control" name="events"
                                value="{{ $stats->events }}">
                        </div>
                        <x-has-error error="events" />
                    </div>
                    <div class="row">
                        <div class="form-group col-lg-6">
                            <label>Members</label>
                            <input type="number" min="0" class="form-control" name="members"
                                value="{{ $stats->members }}">
                            <x-has-error error="members" />
                        </div>
                        <div class="form-group col-lg-6">
                            <label>Training</label>
                            <input type="number" min="0" class="form-control" name="training"
                                value="{{ $stats->training }}">
                            <x-has-error error="training" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-lg-12">
                            <x-image-modal image="{{ $stats->image  ?? ''}}" />
                        </div>
                        <div class="form-group col-lg-12">
                            <label>Image (1920 * 1080)</label>
                            <input type="file" class="dropify" accept=".png,.jpg,.jpeg" name="image">
                            <x-has-error error="image" />
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="form-group col-lg-6">
                            <label>Centers & Units</label>
                            <input type="number" min="0" class="form-control" name="centers_count"
                                value="{{ $stats->centers_count }}">
                            <x-has-error error="centers_count" />
                        </div>
                        <div class="form-group col-lg-6">
                            <label>Staff</label>
                            <input type="number" min="0" class="form-control" name="staff_count"
                                value="{{ $stats->staff_count }}">
                            <x-has-error error="staff_count" />
                        </div>
                    </div> --}}
                    <div class="form-group col-lg-12">
                        <button class="btn btn-success">Save <i class="fa fa-save"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection