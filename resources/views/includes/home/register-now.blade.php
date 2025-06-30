<div id="rs-testimonial" style="background-image: url('{{ asset('pic/bg01.png') }}'); padding: 18px;" class="rs-testimonial mt-70">
    <div class="container">
        <div class="mb-4 uni-icon"><i class="fas fa-university"></i></div>
        <div class="sec-title-join mb-4 text-center">
            <h2>@lang('lang.Join Alumni')</h2>
        </div>
        <div class="row">
            <div class="col-6" >
                <div class="join-title">
                    <h4 class="underline-title">@lang('lang.Sharing')</h4>
                    <p>@lang('lang.your achievements, career moves, promotions, and personal and community recognition.')</p>
                </div>

                <div class="join-title">
                    <h4 class="underline-title">@lang('lang.Benefit')</h4>
                    <p>@lang('lang.from various university services, such as knowledge dissemination activities and various training services.')</p>
                </div>
            </div>

            <div class="col-6" >
                <div class="join-title">
                    <h4 class="underline-title">@lang('lang.Communication')</h4>
                    <p>@lang('lang.with experts to learn about the best career opportunities in various fields.')</p>
                </div>

                <div class="join-title">
                    <h4 class="underline-title">@lang('lang.Contributing')</h4>
                    <p>@lang('lang.to create a sustainable society by providing career advice to ensure career development and encourage continuous learning.')</p>
                </div>

            </div>
        </div>

        <div class="mt-1 row justify-content-center">
            <div class="col-1">
                <a href="{{ route('alumni.front.index') }}" style="background: #384a9c;border: none;" class="btn btn-primary">@lang('lang.Join Now')</a>
            </div>
        </div>
    </div>
</div>