<div class="rs-counter rs-counter-style2 pt-100 pb-70 bg3" style="background-image: url({{ $stats->image }})">
    <div class="container">
        <div class="row">
            @if($stats->units)
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list">
                    <div class="count-icon">
                        <i class="fa fa-user"></i>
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
                        <i class="fa fa-book"></i>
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
                        <i class="fa fa-graduation-cap"></i>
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
                        <i class="fa fa-glass"></i>
                    </div>
                    <h2 class="counter-number plus">375</h2>
                    <h4 class="counter-desc">@lang('lang.events')</h4>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>