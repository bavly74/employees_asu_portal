@extends('layouts.master')
@section('title' , 'Life Essentials')

@section('css')
<link rel="stylesheet" href="{{ asset('css/main.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="{{ asset('/css/swiper-bundle.min.css') }}" />
<link rel="stylesheet" href="{{ asset('/css/style.css') }}" />
   <link rel="stylesheet" href="https://www.asu.edu.eg/asucareercenter/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/postgraduate/app.css">
    <link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/main.css">
    <link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/styles.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/bootstrap.min.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/font-awesome.min.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/animate.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/owl.carousel.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/slick.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/magnific-popup.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/off-canvas.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/rsmenu-main.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/css/rsmenu-transitions.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/style.css">
	<link rel="stylesheet" href="http://www.asu.edu.eg/asucareercenter/css/ltr/responsive.css">
	
	    <link rel="stylesheet" type="text/css" href="https://www.asu.edu.eg/frontend/fonts/flaticon.css">
    <link rel="stylesheet" type="text/css" href="https://www.asu.edu.eg/frontend/fonts/fonts2/flaticon.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@6.4.95/css/materialdesignicons.min.css">
	
	    <style>
        .bg4 {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.1)),
                url(../../images/0bcbb8c0-f87f-4ed4-b2cf-ddeeda03088c.jpg) !important;
        }

        @media (max-width:768px) {
            .banner-title {
                font-size: 30px !important
            }
        }

        .bottom-menu {
            background-color: rgba(245, 150, 11, 1);
        }
    </style>
@endsection

@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay"
    style="background-image: url({{ asset('/storage/uploads/default/internal_bg.jpg') }})">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">Life Essentials</h1>
                </div>
            </div>
        </div>
    </div>
</div>









    @include('postgraduate.hero')

    @include('postgraduate.about')

    @include('postgraduate.services-portal')

    @include('postgraduate.programs')

    @include('postgraduate.services-slider')

    @include('postgraduate.slider')

    @include('postgraduate.stats')

    @include('postgraduate.mobile-app')

    @include('postgraduate.staff')

    @include('postgraduate.about-tabs')

    @include('postgraduate.why-us')

    @include('postgraduate.our-leaders')

    @include('postgraduate.research-services')

    @include('postgraduate.links-section')

    {{-- 2% section --}}

    <div id="rs-courses-categories" class="rs-courses-2 pb-0 mb-50 rs-courses-categories">
        <div class="container">
            <div class="sec-title-2">
                <h2 class="mb-30" style="margin-top: 55px;">
                    {{ App::getLocale() == 'en' ? 'Faculty Of Science' : 'كلية العلوم' }}</h2>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    <div class="courses-item bg-white transition-all transform z-50">
                        <img data-src="{{ asset('images/flags/Azerbaijan.png') }}" alt="icon"
                            class="w-32 h-32 mx-auto rounded-full shadow-lg object-cover"
                            src="{{ asset('images/flags/Azerbaijan.png') }}">
                        <div class="staff-details en:text-left ar:text-right mt-3">
                            <ul>
                                <li class="truncate mb-2"><a href="stafflink">Ahmed</a>
                                </li>
                                <li class="text-sm"><span class="mdi mdi-cube fa-1x"></span>
                                    <span>@lang('tr.dep'):</span>
                                    <span>Department Of Science</span>
                                </li>
                                <li class="text-sm mt-2"><span class="mdi mdi-cube"></span> @lang('tr.email'):
                                    email@test.com
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="courses-item bg-white transition-all transform z-50">
                        <img data-src="{{ asset('images/flags/Azerbaijan.png') }}" alt="icon"
                            class="w-32 h-32 mx-auto rounded-full shadow-lg object-cover"
                            src="{{ asset('images/flags/Azerbaijan.png') }}">
                        <div class="staff-details en:text-left ar:text-right mt-3">
                            <ul>
                                <li class="truncate mb-2"><a href="stafflink">Ahmed</a>
                                </li>
                                <li class="text-sm"><span class="mdi mdi-cube fa-1x"></span>
                                    <span>@lang('tr.dep'):</span>
                                    <span>Department Of Science</span>
                                </li>
                                <li class="text-sm mt-2"><span class="mdi mdi-cube"></span> @lang('tr.email'):
                                    email@test.com
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="courses-item bg-white transition-all transform z-50">
                        <img data-src="{{ asset('images/flags/Azerbaijan.png') }}" alt="icon"
                            class="w-32 h-32 mx-auto rounded-full shadow-lg object-cover"
                            src="{{ asset('images/flags/Azerbaijan.png') }}">
                        <div class="staff-details en:text-left ar:text-right mt-3">
                            <ul>
                                <li class="truncate mb-2"><a href="stafflink">Ahmed</a>
                                </li>
                                <li class="text-sm"><span class="mdi mdi-cube fa-1x"></span>
                                    <span>@lang('tr.dep'):</span>
                                    <span>Department Of Science</span>
                                </li>
                                <li class="text-sm mt-2"><span class="mdi mdi-cube"></span> @lang('tr.email'):
                                    email@test.com
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="courses-item bg-white transition-all transform z-50">
                        <img data-src="{{ asset('images/flags/Azerbaijan.png') }}" alt="icon"
                            class="w-32 h-32 mx-auto rounded-full shadow-lg object-cover"
                            src="{{ asset('images/flags/Azerbaijan.png') }}">
                        <div class="staff-details en:text-left ar:text-right mt-3">
                            <ul>
                                <li class="truncate mb-2"><a href="stafflink">Ahmed</a>
                                </li>
                                <li class="text-sm"><span class="mdi mdi-cube fa-1x"></span>
                                    <span>@lang('tr.dep'):</span>
                                    <span>Department Of Science</span>
                                </li>
                                <li class="text-sm mt-2"><span class="mdi mdi-cube"></span> @lang('tr.email'):
                                    email@test.com
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="rs-courses-categories" class="rs-courses-categories pt-50 pb-70">
        <div class="container">
            <div class="sec-title-2">
                <h2>
                    @if (App::getLocale() == 'en')
                        Smart Services
                    @else
                        الخدمات الذكية
                    @endif
                </h2>
            </div>
            <div class="rs-carousel owl-carousel owl-theme owl-loaded owl-responsive-0" data-loop="true "
                data-items="4" data-margin="30" data-autoplay="true" data-autoplay-timeout="1000"
                data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false"
                data-mobile-device="2" data-mobile-device-nav="true" data-mobile-device-dots="true"
                data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="5"
                data-md-device-nav="true" data-md-device-dots="true">
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/2d27c61373962500c987fe38716ffa10.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">

                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://www.asu.edu.eg/ar/406/page" class="capitalize">My Payroll</a>
                            @else
                                <a href="https://www.asu.edu.eg/ar/406/page" class="capitalize">مٌرتبـي</a>
                            @endif
                        </h4>
                    </div>
                </div>
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/2f2caf7561a17c1239e9454aff1604fd.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">

                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://app.tdcenter.asu.edu.eg/home" class="capitalize">My Training
                                    Courses</a>
                            @else
                                <a href="https://app.tdcenter.asu.edu.eg/home" class="capitalize"> دوراتي
                                    التدريبية</a>
                            @endif
                        </h4>
                    </div>
                </div>
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/0a7f102eb73b6becde2697a366056e12.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">

                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://grants.asu.edu.eg/login" class="capitalize">My Research Projects</a>
                            @else
                                <a href="https://grants.asu.edu.eg/login" class="capitalize">مشاريعي البحثية</a>
                            @endif
                        </h4>
                    </div>
                </div>
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/1418a57a7c6b44c7d437be67657e3b8a.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">

                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://asu2learn.asu.edu.eg/" class="capitalize">E-learning Portal</a>
                            @else
                                <a href="https://asu2learn.asu.edu.eg/" class="capitalize">التعليم الالكترونى</a>
                            @endif
                        </h4>
                    </div>
                </div>
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/7ad2a9cbf3cd0ee574b0d216504aebd9.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">
                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://ums.asu.edu.eg/StaffServices" class="capitalize">Electronic Statement
                                </a>
                            @else
                                <a href="https://ums.asu.edu.eg/StaffServices" class="capitalize">طلب إفادة
                                    الكترونية</a>
                            @endif
                        </h4>
                    </div>
                </div>
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/a1c58b9b192de6ce4bbc997272e942d0.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">

                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://ums.asu.edu.eg/StaffServices" class="capitalize">Status Statement
                                </a>
                            @else
                                <a href="https://ums.asu.edu.eg/StaffServices" class="capitalize">طلب بيـان حـالة</a>
                            @endif
                        </h4>
                    </div>
                </div>
                <div class="owl-item">
                    <div
                        class="courses-item h-56 bg-white shadow-md rounded-md transition-all transform hover:scale-110 z-50">
                        <img src="{{ asset('https://www.asu.edu.eg/141090/_mediacenter/2020/png/a0c9ac9fd3461a0684364937b0d1697e.png') }}"
                            alt="icon" class="w-28 h-28 mx-auto">

                        <h4 class="courses-title">
                            @if (App::getLocale() == 'en')
                                <a href="https://ums.asu.edu.eg/StaffServices" class="capitalize">Vacation Request</a>
                            @else
                                <a href="https://ums.asu.edu.eg/StaffServices" class="capitalize">طلب أجازة</a>
                            @endif
                        </h4>
                    </div>
                </div>


            </div>
        </div>
    </div>

    {{-- 2% section --}}

    {{-- footer --}}


    {{-- footer --}}


    {{-- search modal --}}

    @include('postgraduate.search-modal')

    {{-- search modal --}}
<!--
    <script src="https://www.asu.edu.eg/frontend/js/modernizr-2.8.3.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/jquery.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/bootstrap.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/owl.carousel.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/slick.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/isotope.pkgd.min.js"></script>	
    <script src="https://www.asu.edu.eg/frontend/js/imagesloaded.pkgd.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/wow.min.js"></script>	
    <script src="https://www.asu.edu.eg/frontend/js/waypoints.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/jquery.counterup.min.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/jquery.magnific-popup.min.js"></script>	
    <script src="https://www.asu.edu.eg/frontend/js/rsmenu-main.js"></script>
    <script src="https://www.asu.edu.eg/frontend/js/plugins.js"></script>
-->	
	
	@endsection
@section('js')
  <script src="{{asset('/js/swiper-bundle.min.js')}}"></script>
  <script src="{{asset('/js/sliders.js')}}"></script>
  <script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/modernizr-2.8.3.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/jquery.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/bootstrap.min.js"></script>
	<!-- <script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/owl.carousel.min.js"></script> -->
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/slick.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/isotope.pkgd.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/imagesloaded.pkgd.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/wow.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/waypoints.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/jquery.counterup.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/jquery.magnific-popup.min.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/rsmenu-main.js"></script>
	<script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/plugins.js"></script>
    <script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/js/main.js"></script>
    <script src="https://www.asu.edu.eg/asucareercenter/js/slider.js" type="module"></script>
    <script src="https://www.asu.edu.eg/asucareercenter/js/swiper-bundle.min.js"></script>
    <script src="https://www.asu.edu.eg/asucareercenter/js/postgraduate/app.js"></script>
    <script src="https://www.asu.edu.eg/asucareercenter/js/counter.js"></script>
  @endsection
	

