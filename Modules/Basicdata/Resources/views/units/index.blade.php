@extends('basicdata::layouts.master')
@section('title' , 'View Units')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Units</h1>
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
                            <span>Units</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Unit</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @if(count($errors) >0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }} </li>
                        @endforeach
                        <ul>
                        </ul>
                </div>
                @endif
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name (En)</th>
                            <th class="text-center">Name (AR)</th>
                            <th class="text-center">Small Name For URL</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($units as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                {{ $row->name_en ?? 'N/A' }}
                            </td>
                            <td class="text-center">
                                {{ $row->name_ar ?? 'N/A' }}
                            </td>
                            <td class="text-center">{{ $row->small_name }}</td>
                            <td class="text-center">
                                {{ $row->createdBy->name ?? 'N/A' }}
                            </td>
                            <td class="text-center">{{ $row->created_at }}</td>
                            <td class="text-center">
                                <a href="{{ route('activity.index' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info">Activites</button>
                                </a>
                                <a href="{{ route('units.create' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info">Edit</button>
                                </a>
                                <form action="{{ route('units.delete' , ['id' => $row->id]) }}" method="post"
                                    onsubmit="return confirm('Are You Sure ?')" class="inline-block">
                                    @csrf
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection