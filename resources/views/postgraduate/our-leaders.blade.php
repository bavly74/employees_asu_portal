<div id="rs-testimonial" class="rs-testimonial bg5 sec-spacer mt-70">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2 class="white-color">{{ App::getLocale() == 'en' ? 'Our Leaders' : 'قادتنا' }}</h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel owl-theme owl-responsive-992 owl-loaded" data-loop="false"
                    data-items="1" data-margin="30" data-autoplay="true" data-autoplay-timeout="5000"
                    data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false"
                    data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true"
                    data-ipad-device="1" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="1"
                    data-md-device-nav="true" data-md-device-dots="true">
                    <div class="testimonial-item active">
                        <div class="testi-img">
                            <img src="{{ asset('/images/PHOTO-2021-02-24-10-00-17.jpg') }}" alt="Jhon Smith">
                        </div>
                        <div class="testi-desc">
                            <h4 class="testi-name">
                                {{ App::getLocale() == 'en' ? 'Prof. Dr/ Mohamed Ayman Saleh' : 'أ.د./محمد ايمن صالح' }}
                                <br>
                                <small
                                    style="font-size: 12px;">{{ App::getLocale() == 'en' ? 'Vice President for Graduate Studies and Research' : 'نائب رئيس الجامعة للدراسات العليا والبحوث' }}</small>
                            </h4>
                            <p>
                                @if(App::getLocale() == 'en')

                                Ain Shams University has focused on the position of Ain Shams University in a prominent
                                position in scientific research at the level of Egyptian and international universities,
                                where she worked to contribute to many scientific researches that can contribute to
                                solving the problems of society. This comes in parallel with its interest in publishing
                                many important scientific researches in various fields through international journals.
                                @else
                                ركزت جامعة عين شمس على تبوء الجامعة مكانة مرموقة في البحث العلمي على مستوى الجامعات
                                المصرية والعالمية، حيث عملت على المساهمة في العديد من الأبحاث العلمية التي يمكن أن تساهم
                                في حل مشكلات المجتمع، يأتي ذلك بالتوازي مع اهتمامها بنشر العديد من الأبحاث العلمية في
                                مختلف المجالات عبر المجلات الدولية المحكمة، هذا الجهد مكن جامعة عين شمس من الوصول إلى
                                درجات متقدمة في التصنيفات العالمية للجامعات.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="owl-controls">
                    <div class="owl-nav">
                        <div class="owl-prev"><i class="fa fa-angle-left"></i></div>
                        <div class="owl-next"><i class="fa fa-angle-right"></i></div>
                    </div>
                    <div class="owl-dots">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>