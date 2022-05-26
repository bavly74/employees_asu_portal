<div class="rs-counter rs-counter-style2 pt-100 pb-70 bg3"
    style="background-image: url({{ str_contains($stats->image  , 'pic') ? asset($stats->image) : asset('/storage/' . $stats->image) }})">
    <div class="container">
        <div class="row">
            @if($stats->units)
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list">
                    <div class="count-icon">
                        <i class="fa fa-sitemap"></i>
                    </div>
                    <h2 class="counter-number plus">1200</h2>
                    <h4 class="counter-desc">@lang('lang.units')</h4>
                </div>
            </div>
            @endif
            @if($stats->members)
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list">
                    <div class="count-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h2 class="counter-number plus">40</h2>
                    <h4 class="counter-desc">@lang('lang.members')</h4>
                </div>
            </div>
            @endif
            @if($stats->training)
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list">
                    <div class="count-icon">
                        <i class="fa fa-clipboard"></i>
                    </div>
                    <h2 class="counter-number plus">120</h2>
                    <h4 class="counter-desc">@lang('lang.training')</h4>
                </div>
            </div>
            @endif
            @if($stats->events)
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list">
                    <div class="count-icon">
                        <i class="fa fa-calendar-check-o"></i>
                    </div>
                    <h2 class="counter-number plus">375</h2>
                    <h4 class="counter-desc">@lang('lang.events')</h4>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>