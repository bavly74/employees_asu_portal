<div class="rs-services rs-services-style1">
    <div class="container-fluid">
        <div class="row">
            @foreach ($units as $unit)
            <div class="col-lg-2 col-md-6">
                <div class="services-item rs-animation-hover">
                    <div class="services-icon">
                        <i class="fa fa-cube rs-animation-scale-up"></i>
                    </div>
                    <div class="services-desc">
                        <a href="{{ route('unit' , ['slug' => $unit->small_name]) }}">
                            <h4 class="services-title">{{ $unit->{localized('name')} }}</h4>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>