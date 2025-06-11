<div id="rs-calltoaction" class="rs-calltoaction py-10 mt-70 bg4">
    <div class="container">
        <div class="rs-cta-inner text-center">
            <div class="sec-title mb-50 text-center">
                <h2 class="white-color">
                    {{ App::getLocale() == 'en' ? 'Postgraduate Mobile App' : 'تطبيق المحمول للدراسات العليا' }}
                </h2>
            </div>
            <p class="white-color capitalize">
                {{ App::getLocale() == 'en' ? 'the app have done a greate thing for the postgraduate students
                    services , making the learning process fun and easy.' : 'يحقق التطبيق شيئًا رائعًا لخدمات طلاب الدراسات العليا ، مما جعل عملية التعلم ممتعة وسهلة.' }}
            </p>
            <a class="cta-button" href="#">{{ App::getLocale() == 'en' ? 'Download Now' : 'حمل الاَن' }}</a>
        </div>
    </div>
</div>