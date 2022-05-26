<div class="rs-why-choose py-20">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="sec-title mb-40">
                    <h2>{{ $about->{localized('about_title')} }}</h2>
                </div>
                <div class="choose-desc text-justify {{ lang() == 'en' ? 'dir-ltr' : 'dir-rtl' }}">
                    {{ $about->{localized('about_desc')} }}
                </div>
                @if($about->{localized('link')} != '#')
                <div class="view-btn tw-text-center lg:ar:text-right lg:en:text-left">
                    <a href="{{ $about->{localized('link')} }}" class="mt-3">
                        @lang('lang.more')
                    </a>
                </div>
                @endif
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="choose-img">
                    <img src="{{ asset('/storage/' . $about->image) }}" alt="About Us Image">
                </div>
            </div>
        </div>
    </div>
</div>