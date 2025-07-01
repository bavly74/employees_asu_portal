@extends('layouts.master')
@section('title')
Alumni Profiles
@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection

@section('content')
<div class="rs-breadcrumbs bg16 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title" style="margin: 80px 0 15px;">Profiles</h1>
                    <a href="{{ Route('student.login') }}" style="margin: 30px;padding: 16px;font-size: 20px;font-weight: bold;background: #384a9c;border: none;" class="btn btn-primary">Register Now</a>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>Profiles</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container py-4" style="padding: 18px;
    box-shadow: 1px 2px 7px 0px;
    margin-top: 22px;
    border-radius: 17px;">
    {{-- Filter Form --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('alumni.front.index') }}" method="get" class="form-row">
                {{-- Graduation Year --}}
                <div class="form-group col-md-3">
                    <label for="graduation_year">الاسم</label>
                    <input type="text" name="name" id="name" class="form-control"
                          value="{{ request('name') }}">
                </div>

                {{-- Faculty --}}
                <div class="form-group col-md-3">
                    <label for="faculty">الكلية</label>
                    <select name="faculty" id="faculty" class="form-control">
                        <option value="">اختر الكلية ...</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}" {{ request('faculty') == $faculty->id ? 'selected' : '' }}>
                                {{ $faculty->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Graduation Year --}}
                <div class="form-group col-md-3">
                    <label for="graduation_year">سنة التخرج</label>
                    <input type="number" name="graduation_year" id="graduation_year" class="form-control"
                           placeholder="مثال: 2020" value="{{ request('graduation_year') }}">
                </div>

                {{-- Current Job --}}
                <div class="form-group col-md-3">
                    <label for="current_job">الوظيفة الحالية</label>
                    <input type="text" name="current_job" id="current_job" class="form-control"
                           placeholder="أدخل المسمى الوظيفي" value="{{ request('current_job') }}">
                </div>

                {{-- Submit --}}
                <div class="form-group col-md-3">
                    <button type="submit" class="btn btn-primary">بحث</button>
                    <a href="{{ route('alumni.index') }}" class="btn btn-secondary">إعادة تعيين</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Results Table --}}
    @if(collect(request()->query())->filter()->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Name</th>
                        <th>Graduation Year</th>
                        <th>Faculty</th>
                        <th>Current Job</th>
                        <th>Profile</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td>{{ $row->user->name }}</td>
                            <td>{{ $row->graduation_year }}</td>
                            <td>{{ $row->faculty->name }}</td>
                            <td>{{ $row->current_job }}</td>
                            <td> 
                                <a href="{{ route('alumni.show',['id'=>$row->id]) }}">View Profile</a> 
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No records</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $data->appends(request()->query())->links() }}
        </div>
    @endif

</div>



@endsection