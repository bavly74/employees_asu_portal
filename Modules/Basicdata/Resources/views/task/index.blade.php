@extends('basicdata::layouts.master')
@section('title', 'Informed Consent Data')
@section('content')
    <div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
        <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="mainTitle" style="font-weight: 700;">Informed Consent Data</h1>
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
                                <span>Informed Consent Data</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <div class="container mt-5">
            @if (Session::has('done'))
                <div class="alert alert-success">
                    {{ Session::get('done') }}
                </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('task.exportToExcel', 'waiting') }}" class="btn btn-info mb-4"> Download to Excel
                    </a>
                    <table class="table text-center sample_1 table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center">اسم المتقدم</th>
                                <th class="text-center">رقم المتقدم</th>
                                <th class="text-center">الاميل </th>
                                <th class="text-center"> </th>
                                <th class="text-center"> </th>
                                <th class="text-center"> </th>
                                <th class="text-center"> </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $item)
                                <tr>
                                    <td>{{ $item->fullNameAr }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>
                                        <form action="{{ route('task.approve', $item->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success"> موافقه </button>
                                        </form>
                                    </td>
                                    <td> <a class="btn btn-danger" href="{{ route('task.refuseResult', $item->id) }}">رفض
                                        </a> </td>
                                    <td> <a href="{{ route('task.show', $item->id) }}" class="btn btn-primary"> عرض جميع
                                            البيانات
                                        </a> </td>
				    <td>
					<div class="flex justify-center">
					 <a href="{{ route('task.edit', $item->id) }}" class="btn btn-primary mr-2"> 
						تعديل
                                        </a>
                                        <form action="{{ route('task.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Are You Sure ?')">
                                            @csrf
                                            <button class="btn btn-danger"> حذف </button>
					</form>
					</div>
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
