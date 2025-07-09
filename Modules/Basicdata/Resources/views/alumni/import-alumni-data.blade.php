@extends('basicdata::layouts.master')
@section('title' , 'Alumni')
@section('content')
<div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Alumni Manager</h1>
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
                            <span>Alumni</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Alumni</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <div class="container container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="{{ route('alumni.import') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Add Alumni Data
                            </legend>
                            <div class="row">
                                <div class="form-group">
                                    <label>Excel File</label><a href="{{ asset('Alumni Template.xlsx') }}" download class="btn btn-outline-primary"><i class="fas fa-file-excel"></i> تحميل نموذج Excel</a>
                                    <input type="file" name="excel" class="dropify" accept=".xlsx">
                                </div>

                            </div>
                            <div class="row">
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary pull-right">
                                        Save <i class="fa fa-arrow-circle-right"></i>
                                    </button>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection