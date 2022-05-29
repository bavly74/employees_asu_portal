<div id="rs-latest-news" class="rs-latest-news mb-70">
    <div class="container">
        <div class="sec-title mb-0 text-center">
            <h2>@lang('lang.latest_events')</h2>
        </div>
        <div class="slider-container group mt-5">
            <div class="swiper-container events-slider pb-5" dir="{{ lang() == 'en' ? 'ltr' : 'rtl' }}">
                <div class="swiper-wrapper">
                    @foreach ($events as $row)
                    @php $date = carbon($row->start_at); @endphp
                    <div class="swiper-slide">
                        <a href="{{ route('event' , ['id' => $row->id]) }}" class="z-50">
                            <div class="event-card relative" style="height: 450px;">
                                <div class="date absolute text-center right-5 rounded-md bg-white top-5 z-50 py-2 px-4">
                                    <div class="text-lg font-bold text-black">
                                        {{ $date->format('d') }}
                                        <br>
                                        {{ $date->format('M') }}
                                    </div>
                                </div>
                                <img src="{{ asset('/storage/' . $row->image) }}" alt="Event-Image-{{ $row->id }}"
                                    class="w-full h-full object-cover">
                                <div class="bg-black absolute left-0 top-0 w-full h-full opacity-30 overlay rounded-md">
                                </div>
                                <div class="event-details absolute bottom-8 z-50 w-full p-4">
                                    <div class="location">
                                        <i class="fas fa-map-marker-alt text-white"></i>
                                        <span class="text-white">{{ $row->{localized('location')} }}</span>
                                    </div>
                                    <div class="title line-clamp-3 mt-2">
                                        <h4 class="text-white">{{ $row->{localized('title')} }}</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination !left-2/4 mt-5 !relative"></div>
            </div>
        </div>
        <div class="view-btn text-center">
            <a href="{{ route('events') }}" class="text-white">
                @lang('lang.View All')
            </a>
        </div>
    </div>
</div>
</div>