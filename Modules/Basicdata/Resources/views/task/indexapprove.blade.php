@extends('basicdata::layouts.master')
@section('title', 'Approved Requests')
@section('content')
    <div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
        <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="mainTitle" style="font-weight: 700;">Approved Requests</h1>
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
                        <li style="width:25%">
                            <a href="#">
                                <span>Approved Requests</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        @if (Session::has('done'))
            <div class="alert alert-success">
                {{ Session::get('done') }}
            </div>
        @endif
        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('task.exportToExcel', 1) }}" class="btn btn-info mb-4"> Download to Excel
                    </a>
                    <table class="table table-bordered sample_1">
                        <thead>
                            <tr>
                                <th class="text-center">اسم المتقدم</th>
                                <th class="text-center">رقم المتقدم</th>
                                <th class="text-center">الاميل </th>
                                <th class="text-center"> حاله القبول</th>
                                <th> </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $item)
                                <tr class="text-center">
                                    <td>{{ $item->fullNameAr }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->email }}</td>
                                    @if ($item->status == 1)
                                        <td class="text-success"> تم الموافقه </td>
                                    @endif
                                    <td> 
                                    <a href="{{ route('task.edit', $item->id) }}" class="btn btn-primary mr-2"> تعديل </a>
    
                                    <a href="{{ route('task.show', $item->id) }}" class="btn btn-primary"> عرض جميع
                                            البيانات
                                        </a> </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
