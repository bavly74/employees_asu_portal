<div class="rs-about-style8 pt-70 pb-70" id="about">
    <div class="container">
        <div class="row {{ App::getLocale() == 'en' ? '' : 'flex-row' }}">
            <div class="col-lg-5">
                <div class="img-part mb-3 lg:mb-0">
                    <img src="http://keenitsolutions.com/products/html/edulearn/edulearn-demo/images/about/about.jpg" alt="About Us">
                </div>
            </div>
            <div class="col-lg-7 pl-60 md-pt-40 md-pl-15">
                <div class="sec-title2">
                    <span class="sub-title">{{ App::getLocale() == 'en' ? 'About Us' : 'من نحن' }}</span>
                    <h2 class="title pb-4">
                        @if(App::getLocale() == 'en')
                        Welcome To postgraduate and scientific research affairs
                        @else
                        اهلا بك في موقع الدراسات العليا والبحث العلمي
                        @endif
                    </h2>
                    <p>
                        @if(App::getLocale() == 'en')
                        Researchers are among the important groups at Ain Shams University... Therefore, the Graduate Studies and Research Sector is keen to provide all the best ways to provide scientific, research and educational services that contribute to helping them advance in scientific research and at the same time be a catalyst for them to innovate, excel so that they can contribute in solving society's problems on the one hand, advancing scientific research on the other hand, and raising the university's international ranking on the third hand.
                        @else
                        يعد الباحثين من بين الفئات المهمة في جامعة عين شمس.. لذا يحرص قطاع الدراسات العليا والبحوث على
                        توفير كافة السبل وأفضلها لتقديم الخدمات العلمية والبحثية والتعليمة التي تساهم في مساعدتهم على
                        الرقي بالبحث العلمي وتكون في الوقت نفسه عاملا محفزا لهم على الإبداع والتفوق والتميز ليتمكنوا من
                        المساهمة في حل مشاكل المجتمع من ناحية والنهوض بالبحث العلمي من ناحية ثانية والصعود بتصنيف
                        الجامعة عالميا من ناحية ثالثة.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>