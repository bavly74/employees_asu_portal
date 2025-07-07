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

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">

                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Email</th>
                            <th class="text-center">Faculty</th>
                            <th class="text-center">National ID Image</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->user->name ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->user->email ?? 'N/A' }}</p>
                            </td>
                            
                            <td class="text-center">
                                {{ $row->faculty->name ?? '' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ asset('storage/'.$row->national_id_pic) }}" target="_blank" class="btn btn-primary">View </a>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('alumni.approve',['id'=>$row->id]) }}" class="btn btn-primary">Approve </a>
                                <a href="{{ route('alumni.approve',['id'=>$row->id]) }}" class="ml-4 btn btn-danger">Reject </a>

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