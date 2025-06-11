<div class="container">
    <div class="services swiper-container">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="slide-container flex flex-col justify-center lg:flex-row lg:justify-between">
                    <div class="first-half w-full lg:w-2/4  lg:order-1 lg:pr-2">
                        <h4 class="capitalize text-4xl mb-0">@lang('tr.help_postgraduate')</h4>
                        <h5 class="font-bold text-yellow-500 my-3 capitalize">@lang('tr.sis')</h5>
                        <p class="capitalize">@lang('tr.sis_details')</p>
                        <button
                            class="p-2 bg-black text-white transition-all hover:bg-yellow-500">@lang('tr.know_more')</button>
                    </div>
                    <div
                        class="second-half w-full mb-5 lg:mb-0 lg:w-2/4 text-center {{ App::getlocale() == 'en' ? 'order-1 lg:order-2' : 'lg:pr-2' }}">
                        <img src="{{ asset('images/7c512c95-9ff4-40f9-abb9-f174a8269082.png') }}" alt="service-slider"
                            class="mx-auto">
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="slide-container flex flex-col justify-center lg:flex-row lg:justify-between">
                    <div class="first-half w-full lg:w-2/4  lg:order-1 lg:pr-2">
                        <h4 class="capitalize text-4xl mb-0">@lang('tr.lms')</h4>
                        <p class="capitalize">@lang('tr.lms_details')</p>
                        <button
                            class="p-2 bg-black text-white transition-all hover:bg-yellow-500">@lang('tr.know_more')</button>
                    </div>
                    <div
                        class="second-half w-full mb-5 lg:mb-0 lg:w-2/4 text-center {{ App::getlocale() == 'en' ? 'order-1 lg:order-2' : 'lg:pr-2' }}">
                        <img src="{{ asset('images/4b09ab1a-8607-4848-8882-745400187c37.png') }}" alt="service-slider"
                            class="mx-auto">
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="slide-container flex flex-col justify-center lg:flex-row lg:justify-between">
                    <div class="first-half w-full lg:w-2/4  lg:order-1 lg:pr-2">
                        <h4 class="capitalize text-4xl mb-0">@lang('tr.support_researchers')</h4>
                        <h5 class="font-bold text-yellow-500 my-3 capitalize">@lang('tr.proofreading')</h5>
                        <p class="capitalize">@lang('tr.proofreading_details')</p>
                        <button
                            class="p-2 bg-black text-white transition-all hover:bg-yellow-500">@lang('tr.know_more')</button>
                    </div>
                    <div
                        class="second-half w-full mb-5 lg:mb-0 lg:w-2/4 text-center {{ App::getlocale() == 'en' ? 'order-1 lg:order-2' : 'lg:pr-2' }}">
                        <img src="{{ asset('images/807d8cfc-940b-4cb3-a54e-2ad75edcc141.png') }}" alt="service-slider"
                            class="mx-auto">
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="slide-container flex flex-col justify-center lg:flex-row lg:justify-between">
                    <div class="first-half w-full lg:w-2/4  lg:order-1 lg:pr-2">
                        <h4 class="capitalize text-4xl mb-0">@lang('tr.support_researchers')</h4>
                        <h5 class="font-bold text-yellow-500 my-3 capitalize">@lang('tr.plagiarism')</h5>
                        <p class="capitalize">@lang('tr.plagiarsim_details')</p>
                        <button
                            class="p-2 bg-black text-white transition-all hover:bg-yellow-500">@lang('tr.know_more')</button>
                    </div>
                    <div
                        class="second-half w-full mb-5 lg:mb-0 lg:w-2/4 text-center {{ App::getlocale() == 'en' ? 'order-1 lg:order-2' : 'lg:pr-2' }}">
                        <img src="{{ asset('images/aaa05b56-0407-4f6c-a63a-006f14e6f7c0.png') }}" alt="service-slider"
                            class="mx-auto">
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="slide-container flex flex-col justify-center lg:flex-row lg:justify-between">
                    <div class="first-half w-full lg:w-2/4  lg:order-1 lg:pr-2">
                        <h4 class="capitalize text-4xl mb-0">@lang('tr.support_researchers')</h4>
                        <h5 class="font-bold text-yellow-500 my-3 capitalize">@lang('tr.stats')</h5>
                        <p class="capitalize">@lang('tr.stats_details')</p>
                        <button
                            class="p-2 bg-black text-white transition-all hover:bg-yellow-500">@lang('tr.know_more')</button>
                    </div>
                    <div
                        class="second-half w-full mb-5 lg:mb-0 lg:w-2/4 text-center {{ App::getlocale() == 'en' ? 'order-1 lg:order-2' : 'lg:pr-2' }}">
                        <img src="{{ asset('images/stats.png') }}" alt="service-slider" class="mx-auto">
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination relative"></div>
    </div>
</div>