<div class="rs-counter pt-100 mt-70 pb-70 bg3">
    <div class="container">
        <div class="sec-title white-text mb-50 text-center">
            <h2 class="uppercase">
                {{ App::getLocale() == 'en' ?  'Statistics' : 'الاحصائيات'  }}
            </h2>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">20540</h2>
                    <h6 class="counter-desc uppercase">
                        {{ App::getLocale() == 'en' ?  'postgraduate students' : 'طالب دراسات عليا'  }}
                    </h6>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">48</h2>
                    <h6 class="counter-desc uppercase">
                        {{ App::getLocale() == 'en' ?  'credit hours programs' : 'برنامج للساعات المعتمدة'  }}
                    </h6>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">196</h2>
                    <h6 class="counter-desc uppercase">
                        {{ App::getLocale() == 'en' ?  'research projects' : 'مشروع بحثي'  }}
                    </h6>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">2977</h2>
                    <h6 class="counter-desc uppercase">
                        {{ App::getLocale() == 'en' ?  ' papers in scopus' : 'منشور في Scopus'  }}
                    </h6>
                </div>
            </div>
        </div>
    </div>
</div>