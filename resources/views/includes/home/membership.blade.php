<div id="rs-about-2" class="rs-about-2 mb-70 mt-70" style="background: #f3f3f3;padding: 41px;">
    <div class="container" style="direction: {{app()->getLocale()=="ar" ? 'rtl' :'ltr'}};">
        <div class="sec-title-membership mb-4 text-center">   <h2 style="display: inline-block;">  {{app()->getLocale()=='ar' ? 'عضوية الرابطة' : 'Membership'}}</h2> </div>
        <div class="row">
            <div class="col-md-4">
                <div class="membership-card text-center" >
                    <div class="membership-card-body">
                        <h2 class="membership-card-title">{{app()->getLocale()=='ar' ? 'خريجي عين شمس' : 'ASU GRADUATES'}}</h2>
                        <p class="membership-card-text"> {{app()->getLocale()=='ar' ? 'بكالوريوس من جامعة عين شمس' : "Bachelor's degree from Ain Shams University"}}</p>		
                        <a href=" {{app()->getLocale()=='ar' ? 'https://alumni.asu.edu.eg/ar/page/15/' : 'https://alumni.asu.edu.eg/en/page/15/' }}" >{{app()->getLocale()=='ar'?'المزيد' : 'READ MORE'}}</a>
					
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="membership-card text-center" >
                    <div class="membership-card-body">
                        <h2 class="membership-card-title">{{app()->getLocale()=='ar' ? 'خريجي جامعات اخري' : 'NON ASU GRADUATES'}}</h2>
                        <p class="membership-card-text"> {{app()->getLocale()=='ar' ? 'دبلوم , الماجستير والدكتوراة من جامعة عين شمس' : "Diploma,Master's,Doctorate from ASU"}}</p>
                        <a href="{{app()->getLocale()=='ar' ? 'https://alumni.asu.edu.eg/ar/page/14/' : 'https://alumni.asu.edu.eg/en/page/14/' }}" >{{app()->getLocale()=='ar'?'المزيد' : 'READ MORE'}}</a>
                    </div>
                </div>
            </div>            
            <div class="col-md-4">
                <div class="membership-card text-center" >
                    <div class="membership-card-body">
                        <h2 class="membership-card-title"> {{app()->getLocale()=='ar' ? 'أصدقاء الرابطة' : 'ALUMNI FRIENDS'}}</h2>
                        <p class="membership-card-text">{{app()->getLocale()=='ar' ? 'أصدقاء الخريجين هم أعضاء هيئة التدريس الذين لم يتخرجوا من جامعة عين شمس' : 'Alumni friends are teaching staff who are not graduated from ain shams university'}}</p>
                        <a href="{{app()->getLocale()=='ar' ? 'https://alumni.asu.edu.eg/ar/page/13/' : 'https://alumni.asu.edu.eg/en/page/13/' }}" >{{app()->getLocale()=='ar'?'المزيد' : 'READ MORE'}}</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>