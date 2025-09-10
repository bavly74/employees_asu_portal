@extends('basicdata::layouts.master')
@section('title', 'Refuse Request')
@section('content')
    <div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
        <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="mainTitle" style="font-weight: 700;">Refuse Request</h1>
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
                                <span>Refuse Request</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <div class="container col-4 mt-5">
            <form action="{{ route('task.refuse', $item->id) }}" method="POST">
                <div class="form-group">
                    <label for="">اذكر سبب الرفض</label>
                    <input type="text" name="refuseResult" class="form-control" required>
                </div>
                @csrf
                <th> <button class="btn btn-warning"> رفض الطلب </button> </th>
            </form>
        </div>
    </div>
@endsection
