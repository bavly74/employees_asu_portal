<div id="rs-latest-news" class="rs-latest-news mb-70">
    <div class="container">
        <div class="sec-title mb-0 text-center">
            <h2>@lang('lang.latest_news_events')</h2>
        </div>
        @php $showTabs = false; $newsClass = ''; $evetnsClass = ''; $annClass = '';@endphp
        <div class="tabs my-4 w-10/12 lg:w-4/12 mx-auto shadow-md rounded-md">

            @if($news->count() > 0 && $events->count() == 0 && $announcements->count() == 0)
            @php $showTabs = false; @endphp
            @elseif($news->count() == 0 && $events->count() > 0 || $announcements->count() > 0)
            @php $showTabs = true; @endphp
            @else
            @php $showTabs = true; @endphp
            @endif

            @if($news->count() > 0 && $events->count() > 0 && $announcements->count() > 0)
            @php $newsClass = 'w-4/12'; @endphp
            @php $eventsClass = 'w-4/12'; @endphp
            @php $annClass = 'w-4/12'; @endphp
            @endif

            @if($news->count() > 0 && ($events->count() > 0 || $announcements->count() > 0))
            @php $newsClass = 'w-50'; @endphp
            @endif

            @if($events->count() > 0 && ($news->count() > 0 || $announcements->count() > 0))
            @php $eventsClass = 'w-50'; @endphp
            @endif

            @if($announcements->count() > 0 && ($news->count() > 0 || $events->count() > 0))
            @php $annClass = 'w-50'; @endphp
            @endif

            @if($shoTabs)
            <ul class="flex justify-between{{ $news->count() == 0 ? 'justify-center' :'' }} ar:flex-row-reverse">
                @if($news->count() > 0)
                <li class="active transition-all py-3 cursor-pointer {{ $newsClass }} text-center" data-target=".news">
                    @lang('lang.news')
                </li>
                @endif
                @if($events->count() > 0)
                <li data-target=".events"
                    class="py-3 transition-all cursor-pointer {{ $eventsClass }} text-center {{ $news->count() == 0 ? 'active' : '' }}">
                    @lang('lang.events')
                </li>
                @endif
                @if($announcements->count() > 0)
                <li class="py-3 transition-all cursor-pointer {{ $annClass }} text-center {{ $news->count() == 0 && $events->count() == 0 ? 'active' : '' }}"
                    data-target=".ads">
                    @lang('lang.announcements')
                </li>
                @endif
            </ul>
            @endif
        </div>
        <div class="{{ $news->count() > 0 ? 'tab-active' : '' }} news animate__animated animate__slideInLeft">
            <div class="news-list-block">
                <div class="row">
                    @foreach($news as $row)
                    <div class="col-lg-6 mb-3">
                        <div class="news-list-item">
                            <div class="news-img">
                                <a
                                    href="{{ route('news-details' , ['id' => $row->id , 'slug' => $row->{localized('slug')}]) }}">
                                    <img src="{{ asset('/storage' . $row->image) }}" alt="news-{{ $row->id }}"
                                        class="h-20 w-32 object-cover">
                                </a>
                            </div>
                            <div class="news-content">
                                <h5 class="news-title"><a
                                        href="{{ route('news-details' , ['id' => $row->id ,'slug' => $row->{localized('slug')}]) }}">
                                        <p class="m-0 line-clamp-2">
                                            {{ $row->{localized('title')} }}
                                        </p>
                                    </a>
                                </h5>
                                <div class="news-date">
                                    <i class="fa fa-calendar-check-o"></i>
                                    <span>{{ $row->created_at }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="view-btn text-center">
                    <a href="{{ route('news') }}" class="text-white">
                        @lang('lang.View All')
                    </a>
                </div>
            </div>
        </div>
        <div class="events animate__animated animate__slideInLeft {{ $news->count() == 0 ?  'tab-active': '' }}">
            <div class="news-list-block">
                <div class="row">
                    @foreach($events as $event)
                    <div class="col-lg-6 mb-3">
                        <div class="news-list-item">
                            <div class="news-img">
                                <a
                                    href="{{ route('event' , ['id' => $row->id ,'slug' => $event->{localized('slug')}]) }}">
                                    <img src="{{ asset('/storage' . $event->image) }}" alt="event-{{ $event->id }}"
                                        class="h-20 w-32 object-cover">
                                </a>
                            </div>
                            <div class="news-content">
                                <h5 class="news-title"><a
                                        href="{{ route('event' , ['id' => $event->id ,'slug' => $event->{localized('title')}]) }}">
                                        <p class="m-0 line-clamp-2">
                                            {{ $event->{localized('title')} }}
                                        </p>
                                    </a>
                                </h5>
                                <div class="news-date">
                                    <i class="fa fa-calendar-check-o"></i>
                                    <span>{{ $event->created_at }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="view-btn text-center">
                    <a href="{{ route('events') }}" class="text-white">
                        @lang('lang.View All')
                    </a>
                </div>
            </div>
        </div>
        <div class="ads animate__animated animate__slideInLeft">
            <div class="news-list-block">
                <div class="row {{ $announcements->count() % 4 == 0 ? '' : 'justify-center' }}">
                    @foreach($announcements as $row)
                    <div class="col-lg-3">
                        <div class="event-item !w-full lg:w-auto">
                            <div class="event-img">
                                <img src="{{ asset('/storage' . $row->image) }}" alt="announcement-{{ $row->id }}"
                                    class="w-full object-cover h-48">
                            </div>
                            <a
                                href="{{ route('announcement' , ['id' => $row->id , 'slug' => $row->{localized('slug')}]) }}">
                                <h6 class="event-title bg-gray-100 py-3 text-center uppercase truncate px-2"
                                    dir="{{ App::getLocale() == 'en' ? 'ltr' : 'rtl'  }}">
                                    <i class=" fa fa-info-circle text-black"></i>
                                    {{ $row->{localized('title')} }}
                                </h6>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="view-btn text-center">
                    <a href="{{ route('announcements') }}" class="text-white">
                        @lang('lang.View All')
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>