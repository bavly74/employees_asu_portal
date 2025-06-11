<div id="rs-courses-2" class="rs-courses-2 pb-0">
    <div class="container">
        <div class="sec-title-2">
            <h2 class="mb-30">{{ App::getLocale() == 'en' ? 'Academic Programs' : 'البرامج الأكاديمية' }}</h2>
        </div>
        <div class="row grid">
            <div class="col-lg-4 col-md-6 grid-item">
                <div class="cource-item">
                    <div class="cource-img">
                        <img src="{{ asset('/images/3faf5cd9-e1a6-443a-ab3f-9be87e867a28.jpg') }}" alt="">
                        <a class="image-link" href="#">
                            <i class="fa fa-link"></i>
                        </a>
                    </div>
                    <div class="course-body">
                        <h4 class="course-title text-center">
                            {{ App::getLocale() == 'en' ? 'Diploma' : 'االدبلومات التأهيلية' }}
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 grid-item">
                <div class="cource-item">
                    <div class="cource-img">
                        <img src="{{ asset('/images/83825ccf-58e5-4c2c-86d7-596c64fd902b.png') }}" alt="">
                        <a class="image-link" href="#">
                            <i class="fa fa-link"></i>
                        </a>
                    </div>
                    <div class="course-body">
                        <h4 class="course-title text-center">
                            {{ App::getLocale() == 'en' ? 'Masters' : 'الماجستير' }}

                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 grid-item">
                <div class="cource-item">
                    <div class="cource-img">
                        <img src="{{ asset('/images/c154d168-46c8-4480-a2bf-2b61aaacec5c.jpg') }}" alt="">
                        <a class="image-link" href="#">
                            <i class="fa fa-link"></i>
                        </a>
                    </div>
                    <div class="course-body">
                        <h4 class="course-title text-center">
                            {{ App::getLocale() == 'en' ? 'PHD' : 'الدكتوراه' }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>