@extends('basicdata::layouts.master')
@section('title' , 'Dashboard')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Dashboard </h1>
            </div>.
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard </span>
                </li>
            </ol>
        </div>
    </section>
    <div class="col-lg-12 mt-5">
        <div class="row flex justify-center flex-wrap">
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Sliders</span>
                    <span class="block italic text-lg">{{ $sliders }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-photo fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">News</span>
                    <span class="block italic text-lg">{{ $news }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-file fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Events</span>
                    <span class="block italic text-lg">{{ $events }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-calendar fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Announcements</span>
                    <span class="block italic text-lg">{{ $announcements }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-bullhorn fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Pages</span>
                    <span class="block italic text-lg">{{ $pages }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-files-o fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Users</span>
                    <span class="block italic text-lg">{{ $users }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-users fa-3x"></i>
                </div>
            </div>

            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Services</span>
                    <span class="block italic text-lg">{{ $services }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-cubes fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Center & Units</span>
                    <span class="block italic text-lg">{{ $centers }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-university fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Gallery Images</span>
                    <span class="block italic text-lg">{{ $gallery }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fas fa-images fa-3x"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection