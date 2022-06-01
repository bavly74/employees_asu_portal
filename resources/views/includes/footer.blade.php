<footer id="rs-footer" class="bg3 rs-footer">
    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-12">
                    <h5 class="footer-title">@lang('lang.visitors')</h5>
                    <div class="visits-progress relative en:-left-4 ar:float-right ar:-right-4 w-4/12 lg:w-full">
                        <svg viewbox="0 0 100 100" id="workingLoad" data-total="">
                            <circle cx="50" cy="50" stroke="#eee" fill-opacity="0" stroke-width="2" fill="transparent"
                                r="35" />
                            <circle cx="50" cy="50" stroke-width="3" fill-opacity="0" fill="transparent" stroke="red"
                                r="35" class="transition-all" />
                        </svg>
                        <span class="text-3xl absolute top-2/4 left-2/4 transform -translate-x-2/4 -translate-y-2/4
                                    select-none textCount" data-number="{{ $visits }}">{{ $visits }}</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">
                        @lang('lang.sitemap')
                    </h5>
                    <ul class="sitemap-widget">
                        @foreach(app('footer')->siteMap as $value)
                        <li class="active">
                            <a href="{{ $value->{localized('link')} }}"><i
                                    class="fa fa-angle-right {{ lang() == 'en' ? : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ $value->{localized('name')} }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">
                        @lang('lang.important_links')
                    </h5>
                    <ul class="sitemap-widget">
                        @foreach(app('footer')->importantLinks as $value)
                        <li class="active">
                            <a href="{{ $value->{localized('link')} }}"><i
                                    class="fa fa-angle-right {{ lang() == 'en' ? : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ $value->{localized('name')} }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>

            </div>
            <div class="footer-share">
                <ul>
                    @foreach (app('social') as $row)
                    @if($row->social_platform == 1)
                    <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-facebook"></i></a></li>
                    @elseif($row->social_platform == 2)
                    <li><a class="ar:mr-1" href="{{ $row->{localized('link')} }}"><i class="fa fa-instagram"></i></a>
                    </li>
                    @elseif($row->social_platform == 3)
                    <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-youtube"></i></a></li>
                    @elseif($row->social_platform == 4)
                    <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-twitter"></i></a></li>
                    @elseif($row->social_platform == 5)
                    <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-linkedin"></i></a></li>
                    @else
                    <li><a href="{{ $row->{localized('link')} }}"><i class="fab fa-telegram"></i></a></li>
                    @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="copyright">
                <p>@lang('lang.copyright') © {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</footer>