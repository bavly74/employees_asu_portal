@extends('layouts.master')
@section('title' , trans('lang.Search Results'))
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay"
    style="background-image: url({{ asset('/storage/uploads/default/internal_bg.jpg') }})">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">@lang('lang.Search Results')</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-30 mb-30" style="min-height: 250px;">
    <div class="container">
        <div class="search-results mx-auto w-11/12 lg:w-3/4 mt-10 animate__animated animate__fadeIn">
            <div>
                <h4 class="capitalize">
                    @lang('lang.Search Results')
                </h4>
            </div>
            <ul class="results">
                @foreach ($data as $row)
                @php $toObject = (object) $row; @endphp
                <li class="result border-b-2 border-gray-300 pb-3 mt-2">
                    @if($toObject->type == 'page')
                    <a class="text-black" href="{{ route('page' , ['id' => $toObject->id]) }}"><span>
                            <i class="fa fa-link ar:hidden en:inline-block"></i>
                            {{ route('page' , ['id' => $toObject->id]) }}
                            <i class="fa fa-link ar:inline-block en:hidden"></i> </span></a>
                    <a href="{{ route('page' , ['id' => $toObject->id]) }}">
                        <h5 class="mb-0 mt-3 hover:text-red-600 transition-all duration-150">
                            {{ $toObject->{localized('title')} }}
                        </h5>
                    </a>
                    @elseif($toObject->type == 'news')
                    <a class="text-black" href="{{ route('news-details' , ['id' => $toObject->id]) }}"><span>
                            <i class="fa fa-link ar:hidden en:inline-block"></i>
                            {{ route('news-details' , ['id' => $toObject->id]) }}
                            <i class="fa fa-link ar:inline-block en:hidden"></i> </span>
                    </a>
                    <a href="{{ route('news-details' , ['id' => $toObject->id]) }}">
                        <h5 class="mb-0 mt-3 hover:text-red-600 transition-all duration-150">
                            {{ $toObject->{localized('title')} }}
                        </h5>
                    </a>
                    @elseif($toObject->type == 'event')
                    <a class="text-black" href="{{ route('event' , ['id' => $toObject->id]) }}"><span>
                            <i class="fa fa-link ar:hidden en:inline-block"></i>
                            {{ route('event' , ['id' => $toObject->id]) }}
                            <i class="fa fa-link ar:inline-block en:hidden"></i> </span></a>
                    <a href="{{ route('event' , ['id' => $toObject->id]) }}">
                        <h5 class="mb-0 mt-2 hover:text-red-600 transition-all duration-150">
                            {{ $toObject->{localized('title')} }}
                        </h5>
                    </a>
                    @else
                    @php
                    $link = route('announcement' , ['id' => $toObject->id]);
                    @endphp
                    <a class="text-black" href="{{ $link }}"><span>
                            <i class="fa fa-link ar:hidden en:inline-block"></i>
                            {{ $link }}
                            <i class="fa fa-link ar:inline-block en:hidden"></i> </span></a>
                    <a href="{{ $link }}">
                        <h5 class="mb-0 mt-3 hover:text-red-600 transition-all duration-150">
                            {{ $toObject->{localized('title')} }}
                        </h5>
                    </a>
                    @endif
                </li>
                @endforeach
            </ul>
            <div class="col-lg-8 mx-auto">
                <nav aria-label="Page navigation example" class="mt-50 mb-50 page_nav">
                    {{ $data->appends(request()->query())->links() }}
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection