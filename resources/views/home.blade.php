@extends('layouts.master')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/swiper-bundle.min.css') }}">
<style>
    #home-slider img {
        height: 800px !important;
        object-fit: cover;
    }

    @media (max-width:768px) {
        #home-slider img {
            height: auto !important;
        }
    }
</style>
@endsection
@section('title' , __('lang.home'))
@section('content')
@if($popUp)
@include('includes.home.popup')
@endif
@if($sliders->count() > 0)
@include('includes.home.slider')
@endif
@include('includes.home.units')
@if($about)
@include('includes.home.about')
@endif


@if($achievements->count() > 0)
@include('includes.home.achievements')
@endif


@include('includes.home.register-now')

@if($team->count() > 0)
@include('includes.home.testmonials')
@endif

@include('includes.home.membership')


@if($stats)
@include('includes.home.stats')
@endif



@if($events->count() > 0)
@include('includes.home.news&events')
@endif



@if($services->count() > 0)
@include('includes.home.services')
@endif

@if($block)
@if($block->{localized('title')} && $block->{localized('body')} && $block->image)
@include('includes.home.block')
@endif

@endif

@if(count($centers) > 0)
@include('includes.home.courses-categories')
@endif
@if($banner)

@if($banner->image && $banner->{localized('title')} && $banner->{localized('body')})
@include('includes.home.banner')
@endif
@endif
@if($gallery->count() > 0)
@include('includes.home.gallery')
@endif
@endsection
@section('js')
<script src="{{ asset(mix('/js/app.js')) }}"></script>
<script src="{{ asset('/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset(mix('/js/slider.js')) }}"></script>
<script>
    $('#popUp').modal('show')
</script>
@endsection