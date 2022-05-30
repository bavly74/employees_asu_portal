@extends('basicdata::layouts.master')
@section('title' , 'ESA Team')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">ESA Team</h1>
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
                            <span>ESA Team</span>
                        </a>
                    </li>
                </ul>
            </div>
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
                            <th class="text-center">Name (English)</th>
                            <th class="text-center">Name (Arabic)</th>
                            <th class="text-center">Position (English)</th>
                            <th class="text-center">Position (English)</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->name_en ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->name_ar ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->position_en ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->position_ar ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                {{ $row->createdBy->name ?? 'N/A' }}
                            </td>
                            <td class="text-center">
                                {{ $row->created_at }}
                            </td>
                            <td class="text-center">
                                @checkfor(['root' , 'testmonial_edit'])
                                <a href="{{ route('testmonial.edit' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info">Edit</button>
                                </a>
                                @endcheckfor
                                @checkfor(['root' , 'testmonial_delete'])
                                <form action="{{ route('testmonial.delete' , ['id' => $row->id]) }}" method="post"
                                    class="inline-block" onsubmit="return confirm('Are You Sure ?')">
                                    @csrf
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                                @endcheckfor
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