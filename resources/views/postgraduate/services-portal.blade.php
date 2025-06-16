<div class="rs-services rs-services-style7 mb-70 mt-70" id="services-portal">
    <div class="container">
        <div class="sec-title-2">
            <h2 class="mb-30">{{ App::getLocale() == 'en' ? 'Services Portal' : 'بوابة الخدمات' }}</h2>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-30 {{ App::getLocale() == 'en' ? '' : 'order-1' }}">
                <div class="Services-wrap">
                    <div class="Services-item">
                        <div class="Services-icon relative">
                            <div class="w-full h-full absolute top-0 left-0 bg-black opacity-40"></div>
                            <img src="http://keenitsolutions.com/products/html/edulearn/edulearn-demo/images/about/about.jpg" alt="">
                        </div>
                        <div class="Services-desc">
                            <i class="flaticon-book-1 mb-15"></i>
                            <h4 class="services-title">
                                <a
                                    href="#">{{ App::getLocale() == 'en' ? 'Scientific Research' : 'البحث العلمي' }}</a>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="Services-wrap">
                    <div class="Services-item">
                        <div class="Services-icon relative">
                            <div class="w-full h-full absolute top-0 left-0 bg-black opacity-40"></div>
                            <img src="{{ asset('images/c154d168-46c8-4480-a2bf-2b61aaacec5c.png') }}" alt="">
                        </div>
                        <div class="Services-desc">
                            <i class="flaticon-book mb-15"></i>
                            <h4 class="services-title">
                                <a href="#">{{ App::getLocale() == 'en' ? 'Postgraduate &
                                    Alumni' : 'الدراسات العليا والخرجيين' }}</a>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-lg-3 col-md-6 mb-30">
                <div class="Services-wrap">
                    <div class="Services-item">
                        <div class="Services-icon relative">
                            <div class="w-full h-full absolute top-0 left-0 bg-black opacity-40"></div>
                            <img src="{{ asset('/pic/793445e7-f20d-4afc-9e88-cf3dac831bdc.png') }}" alt="">
        </div>
        <div class="Services-desc">
            <i class="flaticon-book mb-15"></i>
            <h4 class="services-title">
                <a href="">{{ App::getLocale() == 'en' ? 'Staff Services' : 'أعضاء هيئة التدريس' }}</a>
            </h4>
        </div>
    </div>
</div>
</div> --}}
<div class="col-lg-4 col-md-6 mb-30">
    <div class="Services-wrap">
        <div class="Services-item">
            <div class="Services-icon relative">
                <div class="w-full h-full absolute top-0 left-0 bg-black opacity-40"></div>
                <img src="{{ asset('images/e9cfa629-aad0-4fb4-aa27-16d9d22c9fd9.png') }}" alt="Research Consultancy">
            </div>
            <div class="Services-desc">
                <i class="flaticon-tool-2"></i>
                <h4 class="services-title mb-15">
                    <a href="#">
                        {{ App::getLocale() == 'en' ? 'Research Consultancy' : 'الاستشارات اللغوية' }}</a>
                </h4>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>