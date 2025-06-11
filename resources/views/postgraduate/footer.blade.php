<footer id="rs-footer" class="bg3 rs-footer">
    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="row {{ App::getLocale() == 'en' ? '' : 'flex-row' }}">
                <div class="col-lg-4 col-md-12">
                    <div class="about-widget">
                        <img src="{{ asset('frontend/images/logo.png') }}" alt="Footer Logo">
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">{{ App::getLocale() == 'en' ? 'OUR SITEMAP' : 'خريطة الموقع' }}</h5>
                    <ul class="sitemap-widget">
                        <li class="active">
                            <a href="{{ route('home.page') }}"><i
                                    class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Home' : 'الرئيسية' }}</a>
                        </li>
                        <li>
                            <a href="{{ Request::is('/') ? '#rs-about-2' : route('home.page') . '#rs-about-2' }}"><i
                                    class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'About' : 'من نحن' }}</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Admission' : 'القبول' }}</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Academics' : 'البرامج الأكاديمية' }}</a>
                        </li>
                        <li><a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Service Portal' : 'الخدمات' }}</a>
                        </li>
                        <li><a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Scientific Journals' : 'المجلات العلمية' }}</a>
                        </li>
                        <li><a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Smart Systems' : 'الانظمة الذكية' }}</a>
                        </li>
                        <li><a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ App::getLocale() == 'en' ? 'Special Units' : 'الوحدات الخاصة' }}</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-angle-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                    aria-hidden="false"></i>{{ App::getLocale() == 'en' ? 'Media' : 'الأعلام' }}</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">{{ App::getLocale() == 'en' ?  'NEWSLETTER' : 'النشرة الاخبارية' }}</h5>
                    <p>
                        @if(App::getLocale() == 'en')
                        Sign Up to Our Newsletter to Get Latest Updates &amp; Services
                        @else
                        سجل ليصلك احدث الاخبار
                        @endif
                    </p>
                    <form class="news-form">
                        <input type="text" class="form-input"
                            placeholder="{{ App::getLocale() == 'en' ? 'Email Address' : 'البريد الالكتروني' }}">
                        <button type="submit" class="form-button"><i
                                class="fa fa-arrow-right {{ App::getLocale() == 'en' ? '' : 'rotateY180' }}"
                                aria-hidden="true"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-share">
                <ul>
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-pinterest-p"></i></a></li>
                    <li><a href="#"><i class="fa fa-vimeo"></i></a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="copyright">
                <p>© {{ date('Y') }} <a
                        href="http://asu.edu.eg">{{ App::getLocale() == 'en' ? 'ASU' : 'جامعة عين شمس' }}</a>.
                    {{ App::getLocale() == 'en' ? 'All Rights Reserved' : 'جميع الحقوق محفوظة' }}.</p>
            </div>
        </div>
    </div>
</footer>