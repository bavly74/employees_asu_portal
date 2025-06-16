<div class="container">
    <div class="sec-title mb-50">
        <h2>{{ App::getLocale() == 'en' ? 'OUR Gallery' : 'معرض الصور' }}</h2>
    </div>
</div>
<div class="rs-gallery rs-gallery-section">
    <div class="rs-carousel owl-carousel" data-loop="false" data-items="5" data-margin="0" data-autoplay="true"
        data-autoplay-timeout="8000" data-smart-speed="2000" data-dots="false" data-nav="false" data-nav-speed="false"
        data-mobile-device="2" data-mobile-device-nav="false" data-mobile-device-dots="false" data-ipad-device="4"
        data-ipad-device-nav="false" data-ipad-device-dots="false" data-md-device="5" data-md-device-nav="false"
        data-md-device-dots="false">
        <div class="single-gallery">
            <img src="{{ asset('/images/glenn-carstens-peters-npxXWgQ33ZQ-unsplash.jpg') }}" alt="image" />
            <div class="popup-icon">
                <a class="image-popup" href="{{ asset('/images/glenn-carstens-peters-npxXWgQ33ZQ-unsplash.jpg') }}">
                    <i class="fa fa-plus-circle"></i>
                </a>
            </div>
        </div>
        <div class="single-gallery">
            <img src="{{ asset('/images/heylagostechie-IgUR1iX0mqM-unsplash.jpg') }}" alt="image" />
            <div class="popup-icon">
                <a class="image-popup" href="{{ asset('/images/heylagostechie-IgUR1iX0mqM-unsplash.jpg') }}">
                    <i class="fa fa-plus-circle"></i>
                </a>
            </div>
        </div>
        <div class="single-gallery">
            <img src="{{ asset('/images/brooke-cagle-g1Kr4Ozfoac-unsplash.jpg') }}" alt="image" />
            <div class="popup-icon">
                <a class="image-popup" href="{{ asset('/images/brooke-cagle-g1Kr4Ozfoac-unsplash.jpg') }}">
                    <i class="fa fa-plus-circle"></i>
                </a>
            </div>
        </div>
    </div>
</div>