<div id="rs-events" class="rs-events sec-color py-14">
    <div class="container">
        <div class="row rs-vertical-middle">
            <div class="col-lg-4 col-md-12">
                <div class="sec-title mb-30">
                    <h2>@lang('lang.events')</h2>
                </div>
                <p class="mobile-mb-50">
                    <a href="{{ route('events') }}" class='readon2'>@lang('tr.View All Events') <i
                            class="fa fa-angle-double-right rotateY180"></i></a>
                </p>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="rs-carousel owl-carousel rs-navigation-2" data-loop="true" data-items="2" data-margin="30"
                    data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true"
                    data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true"
                    data-mobile-device-dots="true" data-ipad-device="2" data-ipad-device-nav="true"
                    data-ipad-device-dots="true" data-md-device="2" data-md-device-nav="true" data-md-device-dots="true"
                    data-dir="{{ App::getLocale() }}">
                    @foreach($events as $event)
                    <div class="event-item">
                        <div class="event-img">
                            <img src='{{ $event->image_url }}' alt="{{ $event->{lang('title')} }}"
                                style='height: 250px;' />
                            <a class="image-link"
                                href="{{ route('event', [$event->id, make_slug($event->title_en) ]) }}"
                                title="University Tour 2018">
                                <i class="fa fa-link"></i>
                            </a>
                        </div>
                        <div class="events-details sec-color">
                            <div class="event-date">
                                <i class="fa fa-calendar"></i>
                                <span>{{ $event->event_start_date }}</span>
                            </div>
                            <h4 class="event-title"><a style='font-weight: normal'
                                    href="{{ route('event', [$event->id, make_slug($event->title_en) ]) }}">{{
                                    $event->{lang('title')} }}</a>
                            </h4>

                            <div class="event-btn">
                                <a href="{{ route('event', [$event->id, make_slug($event->title_en) ]) }}">
                                    @lang('tr.Join Event') <i class="fa fa-angle-double-right rotateY180"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>