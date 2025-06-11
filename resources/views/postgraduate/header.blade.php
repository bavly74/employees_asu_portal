<div class="full-width-header">
    <!-- Toolbar Start -->
    <div class="rs-toolbar">
        <div class="container">
            <div class="row {{ App::getLocale() == 'en' ? '' : 'flex-row' }}">
                <div class="col-md-6">
                    <div class="rs-toolbar-left">
                        <div class="welcome-message">
                            <i class="fa fa-bank"></i><span class="text-capitalize">
                                @if (App::getlocale() == 'en')
                                postgraduate and Scientific research
                                affairs
                                @else
                                الدراسات العليا و البحث العلمي
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rs-toolbar-right {{ App::getLocale() == 'en' ? '' : 'text-left' }}">
                        <div class="toolbar-share-icon">
                            <ul>
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                @if(request()->segment(2) == '' || request()->segment(2) == 'research-upload')
                                <li>
                                    @if( App::getlocale() == 'ar' )
                                    <a id="language-url" title="{{app()->getLocale()}}"
                                        href="{{urlLocale('en')}}">English</a>
                                    @else
                                    <a id="language-url" title="{{app()->getLocale()}}"
                                        href="{{urlLocale('ar')}}">عربي</a>
                                    @endif
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Toolbar End -->

    <!--Header Start-->
    <header id="rs-header" class="rs-header">
        <!-- Header Top Start -->
        <div class="rs-header-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-12 align-self-center {{ App::getLocale() == 'en' ? '' : 'order-2' }}">
                        <div class="logo-area">
                            <a href="{{ route('home.page') }}"><img src="{{ asset('frontend/images/logo.png') }}" alt="logo"></a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 align-self-center">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="header-contact {{ App::getLocale() == 'en' ? '' : 'pull-left' }}">
                                    <div id="phone-details" class="widget-text">
                                        <i class="fa fa-phone"></i>
                                        <div class="info-text">
                                            <a href="tel:4155551234">
                                                <span>
                                                    @if (App::getLocale() == 'en')
                                                    Call Us
                                                    @else
                                                    اتصل بنا
                                                    @endif
                                                </span>
                                                415 555 1234
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="header-contact {{ App::getLocale() == 'en' ? '' : 'pull-left' }}">
                                    <div id="info-details" class="widget-text">
                                        <i class="fa fa-envelope"></i>
                                        <div class="info-text">
                                            <a href="mailto:info@domain.com">
                                                <span>
                                                    @if (App::getLocale() == 'en')
                                                    Mail Us
                                                    @else
                                                    راسلنا
                                                    @endif
                                                </span>
                                                info@domain.com
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header Top End -->

        <!-- Menu Start -->
        <div class="menu-area menu-sticky">
            <div class="container">
                <div class="main-menu">
                    <div class="row">
                        <div class="col-sm-12">
                            <a class="rs-menu-toggle rs-menu-toggle-close"><i class="fa fa-bars"></i>Menu</a>
                            @if(App::getLocale() == 'en')
                            <nav class="rs-menu rs-menu-close" style="height: 0px;">
                                <ul class="nav-menu">
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Home</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        About Us</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Admission</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Academics</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Services Portal</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Scientific Journals</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Smart Systems</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Special Units</a>
                                    </li>
                                    <li> <a target="_self"  href="{{ route('home.page') }}">
                                        Media</a>
                                    </li>
                                </ul>
                            </nav>
                            @else
                            <nav class="rs-menu rs-menu-close" style="height: 0px;">
                                <ul class="nav-menu">
                                    <li>
                                        <a href="http://newportal.asu.edu.eg/postgraduateaffairs/"
                                            target="_self">الرئيسية</a>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <a href="#" target="_self">من نحن</a>
                                        {{-- <ul class="sub-menu">
                                            <li><a href="#" target="_self">vision &amp; mission</a> </li>
                                            <li><a href="#" target="_self">Sector Board</a> </li>
                                            <li><a href="#" target="_self">الاقسام</a> </li>
                                        </ul> --}}
                                        <span class="rs-menu-parent"><i class="fa fa-angle-down"
                                                aria-hidden="true"></i></span>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">القبول</a>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">البرامج الأكاديمية</a>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">الخدمات </a>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">المجلات العلمية</a>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">الانظمة الذكية</a>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">الوحدات الخاصة</a>
                                    </li>
                                    <li>
                                        <a href="#" target="_self">الأعلام</a>
                                    </li>
                                </ul>
                            </nav>
                            @endif
                            <div class="right-bar-icon rs-offcanvas-link text-right">
                                <a class="hidden-xs rs-search" data-target=".search-modal" data-toggle="modal"
                                    href="#"><i class="fa fa-search"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Menu End -->
    </header>
    <!--Header End-->

</div>