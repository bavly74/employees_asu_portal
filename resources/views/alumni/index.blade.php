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
                        <h1 class="page-title" style="margin: 80px 0 15px;">@lang('lang.ASU Alumni Portal')</h1>
                        <a href="{{ Route('student.login') }}" style="margin: 30px;padding: 16px;font-size: 20px;font-weight: bold;background: #384a9c;border: none;" class="btn btn-primary">@lang('lang.Login')</a>
                        <ul>
                            <li>
                                <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                            </li>
                            <li>@lang('lang.ASU Alumni Portal')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container py-4" >
        <div class="sec-title mb-3">
                <h2 class="m-0">@lang('lang.Search Alumni')</h2>
        </div>
        {{-- Filter Form --}}
        <div class="row mb-4" style="padding: 18px;box-shadow: 1px 2px 7px 0px;margin-top: 22px;border-radius: 17px;">
            <div class="col-md-12">
                <form action="{{ route('alumni.front.index') }}" method="get" class="form-row">
                    {{-- Graduation Year --}}
                    <div class="form-group col-md-3">
                        <label for="graduation_year">@lang('lang.Name')</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ request('name') }}">
                    </div>

                    {{-- Faculty --}}
                    <div class="form-group col-md-3">
                        <label for="faculty">@lang('lang.Faculty')</label>
                        <select name="faculty" id="faculty" class="form-control">
                            <option value="">Choose ...</option>
                            @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}" {{ request('faculty') == $faculty->id ? 'selected' : '' }}>
                                    {{ $faculty->name_ar }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Graduation Year --}}
                    <div class="form-group col-md-3">
                        <label for="graduation_year">@lang('lang.Graduation year')</label>
                        <input type="number" name="graduation_year" id="graduation_year" class="form-control"
                            placeholder="2020" value="{{ request('graduation_year') }}">
                    </div>

                    {{-- Current Job --}}
                    <div class="form-group col-md-3">
                        <label for="current_job">@lang('lang.Current Job')</label>
                        <input type="text" name="current_job" id="current_job" class="form-control"
                            placeholder="Job title" value="{{ request('current_job') }}">
                    </div>

                    {{-- Submit --}}
                    <div class="form-group col-md-3">
                        <button type="submit" class="btn btn-primary">@lang('lang.Search')</button>
                        <a href="{{ route('alumni.index') }}" class="btn btn-secondary">@lang('lang.Reset')</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Results Table --}}
        @if(collect(request()->query())->filter()->isNotEmpty())
            <div class="table-responsive mt-5">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>@lang('lang.Name')</th>
                            <th>@lang('lang.Graduation year')</th>
                            <th>@lang('lang.Faculty')</th>
                            <th>@lang('lang.Current Job')</th>
                            <th>@lang('lang.Profile')</th>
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
                                    <a href="{{ route('alumni.show',['id'=>$row->id]) }}">@lang('lang.View Profile')</a> 
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">@lang('lang.No records')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $data->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

    <div class="container py-4 mt-5">
        
        <div class="sec-title mb-4">
                <h2 class="m-0">@lang('lang.Services provided to Graduates')</h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel owl-theme owl-loaded owl-responsive-992" data-loop="false"
                    data-items="3" data-margin="30" data-autoplay="true" data-autoplay-timeout="5000"
                    data-smart-speed="1200" data-dots="false" data-nav="false" data-nav-speed="false"
                    data-mobile-device="2" data-mobile-device-nav="false" data-mobile-device-dots="false"
                    data-ipad-device="3" data-ipad-device-nav="false" data-ipad-device-dots="false" data-md-device="3"
                    data-md-device-nav="false" data-md-device-dots="false">

                    <div class="testimonial-item">
                        <a href="#" data-target="#teamModal-1" data-toggle="modal">
                            <div
                                class="img w-52 h-52  border-8 border-white shadow-lg overflow-hidden mx-auto">
                                <img src="{{ asset('pic/Job Fair.jpeg') }}" alt="Team-1"
                                    loading="lazy">
                            </div>
                            <div class="text-center mt-4">
                                <h4 class="capitalize">@lang('lang.Employment and career development services')</h4>
                            </div>
                        </a>
                    </div>

                    <div class="testimonial-item">
                        <a href="#" data-target="#teamModal-2" data-toggle="modal">
                            <div
                                class="img w-52 h-52  border-8 border-white shadow-lg overflow-hidden mx-auto">
                                <img src="{{ asset('pic/consult.jpg') }}" alt="Team-2"
                                    loading="lazy">
                            </div>
                            <div class="text-center mt-4">
                                <h4 class="capitalize">@lang('lang.Consulting Services')</h4>
                            </div>
                        </a>
                    </div>

                    <div class="testimonial-item">
                        <a href="#" data-target="#teamModal-3" data-toggle="modal">
                            <div
                                class="img w-52 h-52  border-8 border-white shadow-lg overflow-hidden mx-auto">
                                <img src="{{ asset('pic/Alumni.jpeg') }}" alt="Team-3"
                                    loading="lazy">
                            </div>
                            <div class="text-center mt-4">
                                <h4 class="capitalize">@lang('lang.Association activity')</h4>
                            </div>
                        </a>
                    </div>


                    <div class="testimonial-item">
                        <a href="#" data-target="#teamModal-4" data-toggle="modal">
                            <div
                                class="img w-52 h-52  border-8 border-white shadow-lg overflow-hidden mx-auto">
                                <img src="{{ asset('pic/alumni3.jpeg') }}" alt="Team-4"
                                    loading="lazy">
                            </div>
                            <div class="text-center mt-4">
                                <h4 class="capitalize">@lang('lang.Organizing workshops for Graduates')</h4>
                            </div>
                        </a>
                    </div>

                    <div class="testimonial-item">
                        <a href="#" data-target="#teamModal-5" data-toggle="modal">
                            <div
                                class="img w-52 h-52  border-8 border-white shadow-lg overflow-hidden mx-auto">
                                <img src="{{ asset('pic/alumni4.jpeg') }}" alt="Team-5"
                                    loading="lazy">
                            </div>
                            <div class="text-center mt-4">
                                <h4 class="capitalize">@lang('lang.Other Services')</h4>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>




@endsection