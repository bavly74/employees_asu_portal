@extends('layouts.master')
@section('title')
Alumni Profiles
@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection

@section('content')
<div class="container py-4">
    {{-- Filter Form --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('alumni.index') }}" method="get" class="form-row">

                {{-- Faculty --}}
                <div class="form-group col-md-4">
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
                <div class="form-group col-md-4">
                    <label for="graduation_year">سنة التخرج</label>
                    <input type="number" name="graduation_year" id="graduation_year" class="form-control"
                           placeholder="مثال: 2020" value="{{ request('graduation_year') }}">
                </div>

                {{-- Current Job --}}
                <div class="form-group col-md-4">
                    <label for="current_job">الوظيفة الحالية</label>
                    <input type="text" name="current_job" id="current_job" class="form-control"
                           placeholder="أدخل المسمى الوظيفي" value="{{ request('current_job') }}">
                </div>

                {{-- Submit --}}
                <div class="form-group col-md-12 mt-2">
                    <button type="submit" class="btn btn-primary">بحث</button>
                    <a href="{{ route('alumni.index') }}" class="btn btn-secondary">إعادة تعيين</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="row">
        <div class="col">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>الاسم</th>
                            <th>سنة التخرج</th>
                            <th>الوظيفة الحالية</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                            <tr>
                                <td>{{ $row->user->name }}</td>
                                <td>{{ $row->graduation_year }}</td>
                                <td>{{ $row->current_job }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">لا توجد بيانات مطابقة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $data->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>



@endsection