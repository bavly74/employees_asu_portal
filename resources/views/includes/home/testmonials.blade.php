<div id="rs-testimonial" class="rs-testimonial mt-70 mb-70">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2>@lang('lang.leaders')</h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel owl-theme owl-loaded owl-responsive-992" data-loop="false"
                    data-items="3" data-margin="30" data-autoplay="true" data-autoplay-timeout="5000"
                    data-smart-speed="1200" data-dots="false" data-nav="false" data-nav-speed="false"
                    data-mobile-device="2" data-mobile-device-nav="false" data-mobile-device-dots="false"
                    data-ipad-device="3" data-ipad-device-nav="false" data-ipad-device-dots="false" data-md-device="3"
                    data-md-device-nav="false" data-md-device-dots="false">
                    @foreach ($team as $row)
                    <div class="testimonial-item">
                        <a href="#" data-target="#teamModal-{{ $row->id }}" data-toggle="modal">
                            <div
                                class="img w-52 h-52 rounded-full border-8 border-white shadow-lg overflow-hidden mx-auto">
                                <img src="{{ asset('/storage/' . $row->image) }}" alt="Team-{{ $row->id }}"
                                    loading="lazy">
                            </div>
                            <div class="text-center mt-4">
                                <h4 class="capitalize">{{ $row->{localized('name')} }}</h4>
                                <p class="line-clamp-3 italic capitalize" style="color: var(--main--color)">{{
                                    $row->{localized('position')} }}</p>
                                @if($row->SocialLinks->count() > 0)
                                <div class="icons">
                                    @foreach ($row->SocialLinks as $link)
                                    @if($link->key == 'mail')
                                    <a href="mailto:{{ $link->value }}" class="bg-white shadow-md">
                                        <i class="{{ $platforms[$link->key] }}"></i>
                                    </a>
                                    @else
                                    <a href="{{ $link->value }}"
                                        class="bg-white shadow-md mr-2 rounded-full p-2 inline-flex w-10 h-10 justify-center items-center text-center">
                                        <i class="{{ $platforms[$link->key] }}"></i>
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@foreach ($team as $row)
@include('includes.home.teamModal')
@endforeach