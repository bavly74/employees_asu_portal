<div class="container mt-50">
    <div class="sec-title mb-50 text-center">
        <h2>@lang('lang.ACHIEVEMENTS')</h2>
    </div>
</div>
<div id="rs-partner" class="rs-partner pt-70 pb-70">
    <div class="container">
        <div class="rs-carousel owl-carousel owl-loaded owl-drag" data-loop="false" data-items="5" data-margin="80"
            data-autoplay="true" data-autoplay-timeout="5000" data-smart-speed="2000" data-dots="false" data-nav="false"
            data-nav-speed="false" data-mobile-device="2" data-mobile-device-nav="false" data-mobile-device-dots="false"
            data-ipad-device="4" data-ipad-device-nav="false" data-ipad-device-dots="false" data-md-device="5"
            data-md-device-nav="false" data-md-device-dots="false">
            @foreach ($achievements as $row)
            <div class="partner-item">
                <a href="#"><img src="{{ asset('/storage/' . $row->image) }}" alt="Achievement Image"></a>
            </div>
            @endforeach
        </div>
    </div>
</div>