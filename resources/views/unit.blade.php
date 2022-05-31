@extends('layouts.master')
@section('title')
{{ $unit->{localized('name')} }}
@endsection
@section('metaDesc'){{ $unit->{localized('desc_seo')} }}@endsection
@section('tags'){{ $unit->{localized('tags')} }}@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">{{ $unit->{localized('name')} }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-30 mb-30" style="min-height: 250px;">
    <div class="container">
        <div class="rs-why-choose py-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="sec-title mb-40">
                            <h2>@lang('lang.about_unit')</h2>
                        </div>
                        <div class="choose-desc text-justify {{ lang() == 'en' ? 'dir-ltr' : 'dir-rtl' }}">
                            {{ $unit->{localized('about')} }}
                        </div>

                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="choose-img">
                            <img src="{{ asset('/storage/' . $unit->about_img) }}" alt="Why Choose Us">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sec-color">
            {!! $unit->{localized('structure')} !!}
        </div>
        <div id="rs-calltoaction" class="rs-calltoaction sec-spacer bg4 mt-50 mb-50 relative"
            style="background-image: url({{ asset('/storage/' . $unit->vision_img) }})">
            <div class="bg-black absolute left-0 top-0 w-full h-full opacity-50 z-0"></div>
            <div class="container">
                <div class="rs-cta-inner text-center">
                    <div class="sec-title mb-4 text-center">
                        <h2 class="white-color">@lang('lang.vision')</h2>
                    </div>
                    <p class="white-color relative">{{ $unit->{localized('vision')} }}</p>
                </div>
            </div>
        </div>
    </div>
    <div id="rs-calltoaction" class="rs-calltoaction sec-spacer mt-50 mb-50 relative">
        <div class="container">
            <div class="rs-cta-inner text-center">
                <div class="sec-title mb-4 text-center">
                    <h2>@lang('lang.mission')</h2>
                </div>
                <p class=relative">{{ $unit->{localized('mission')} }}</p>
            </div>
        </div>
    </div>
    <div id="rs-calltoaction" class="rs-calltoaction sec-spacer bg4 mt-50 mb-50 relative"
        style="background-image: url({{ asset('/storage/' . $unit->objectives_img) }})">
        <div class="bg-black absolute left-0 top-0 w-full h-full opacity-50 z-0"></div>
        <div class="container">
            <div class="rs-cta-inner text-center">
                <div class="sec-title mb-4 text-center">
                    <h2 class="white-color">@lang('lang.OUR OBJECTIVES')</h2>
                </div>
                <p class="white-color relative">{{ $unit->{localized('objectives')} }}</p>
            </div>
        </div>
    </div>
    @if($unit->activity->count() > 0)
    <div id="rs-events" class="rs-events sec-color py-14">
        <div class="container">
            <div class="row rs-vertical-middle">
                <div class="col-lg-4 col-md-12">
                    <div class="sec-title mb-30">
                        <h2>@lang('lang.activities')</h2>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="rs-carousel owl-carousel rs-navigation-2" data-loop="true" data-items="2"
                        data-margin="30" data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200"
                        data-dots="true" data-nav="true" data-nav-speed="false" data-mobile-device="1"
                        data-mobile-device-nav="true" data-mobile-device-dots="true" data-ipad-device="2"
                        data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="2"
                        data-md-device-nav="true" data-md-device-dots="true" data-dir="{{ App::getLocale() }}">
                        @foreach($unit->activity as $event)
                        <div class="event-item">
                            <div class="event-img">
                                <img src='{{ asset(' /storage' . $event->image) }}' alt="{{ $event->{lang('name')} }}"
                                style='height: 250px;' />
                                <a class="image-link" href="{{ route('activity', [$event->id]) }}"
                                    title="University Tour 2018">
                                    <i class="fa fa-link"></i>
                                </a>
                            </div>
                            <div class="events-details sec-color">
                                <h4 class="event-title"><a style='font-weight: normal'
                                        href="{{ route('activity', [$event->id]) }}">{{
                                        $event->{lang('title')} }}</a>
                                </h4>
                                <div class="event-btn">
                                    <a href="{{ route('activity', [$event->id]) }}">
                                        @lang('lang.more') <i class="fa fa-angle-double-right rotateY180"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
<div class="row">

    {{-- <div class="col-md-12 page_content">
        {!! $page->{localized('body')} !!}
    </div> --}}
</div>
</div>
</div>
@endsection