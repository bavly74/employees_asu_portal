@extends('basicdata::layouts.master')
@section('title', 'Show Informed Consent Data')
@section('content')
    <div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
        <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="mainTitle" style="font-weight: 700;">Show Informed Consent Data</h1>
                    <br>
                    <ul class="breadcrumbs">
                        <li>
                            <a id="first" href="#">
                                <span>You Are Here</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard') }}">
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li style="width:25%">
                            <a href="#">
                                <span>Show Informed Consent Data</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <div class="container">
            <div class="card">
                <div class="card-body">
		  @if($item->status == 'waiting')
                 <div class="col-lg-12 flex my-3">
                  <form action="{{ route('task.approve', $item->id) }}" method="POST">
                         @csrf
                     <button class="btn btn-success mr-2"> موافقه </button>
                   </form>

                   <a class="btn btn-danger" href="{{ route('task.refuseResult', $item->id) }}">رفض
                    </a>
                </div>
                @endif
 <table class="table border border-primary table-bordered mt-5">

                        <tr class="border border-info">
                            <th class="border"> حاله الموافقه </th>                            <th class="border">{{ $item->status }}</th>
                        </tr>
                   <!--     <tr class="border border-info">
                            <th class="border"> رقم الوثيقه </th>
                            <th class="border">{{ $item->id }}</th>
                        </tr> -->
                        <tr class="border border-info">
                            <th class="border">1. أسم الباحث الرئيسي ( رباعي ) باللغة العربية </th>
                            <th class="border">{{ $item->fullNameAr }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border">2. أسم الباحث الرئيسي ( رباعي ) باللغة الإنجليزية </th>
                            <th class="border">{{ $item->fullNameEn }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 3. الرقم القومي للباحث الرئيسي </th>
                            <th class="border">{{ $item->notionalId }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 4. جهة العمل </th>
                            <th class="border">{{ $item->workStation }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 5. الأيميل الرسمي التي سيتم عليه التواصل </th>
                            <th class="border">{{ $item->email }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border">6. رقم التليفون </th>
                            <th class="border">{{ $item->phone }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 7. رقم الواتس أب </th>
                            <th class="border">{{ $item->whatsAppNumber }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 8. الدرجة العلمية الحاصل عليها الباحث </th>
                            <th class="border">{{ $item->educationdegree }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border">9. القسم الأكاديمي التابع له </th>
                            <th class="border">{{ $item->mejor }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 10. التخصص الأكاديمي </th>
                            <th class="border">{{ $item->mejor2 }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border">11. سنة القيد </th>
                            <th class="border">{{ $item->joinDate }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 12. نوع البحث : </th>
                            <th class="border">{{ $item->reashrchType }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 13. المعدل التراكمي (GPA) للباحث المقيد بالدراسات العليا </th>
                            <th class="border">{{ $item->GPA }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 14. أسم البحث باللغة العربية : </th>
                            <th class="border">{{ $item->reasarchNameAr }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 15. أسم البحث باللغة الإنجليزية : </th>
                            <th class="border">{{ $item->reasarchNameEn }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border">16. أسم المشرف الرئيسي </th>
                            <th class="border">{{ $item->superNameAr }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 17. المؤسسة التابع لها المشرف الرئيسي </th>
                            <th class="border">{{ $item->orgSuperName }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 18. أسم المشرف المساعد</th>
                            <th class="border">{{ $item->superAssestNameEn }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> 19. المؤسسة التابع لها المشرف المساعد </th>
                            <th class="border">{{ $item->orgnizationName }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> رقم الموافقة المستنيرة: </th>
                            <th class="border">{{ $item->numberOfApprove }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> تاريخ الموافقة المبدئية </th>
                            <th class="border">{{ $start_date }}</th>
                        </tr>
                        <tr class="border border-info">
                            <th class="border"> تاريخ الموافقة النهائية  </th>
                            <th class="border">{{ $end_date }}</th>
                        </tr>

                        <tr class="border border-info">
                            <th class="border"> نوع الدراسة </th>
                            <th class="border">{{$item->education_type }}</th>
                        </tr>
                        
                        <tr class="border border-info">
                            <th class="border"> تاريخ بداية الدراسة </th>
                            <th class="border">{{$item->education_start_date }}</th>
                        </tr>

                        <tr class="border border-info">
                            <th class="border"> تاريخ نهاية الدراسة </th>
                            <th class="border">{{$item->education_end_date }}</th>
                        </tr>

                        <tr class="border border-info">
                            <th class="border"> النشر </th>
                            @if(isset($item->published))
                            <th class="border">{{$item->published==1 ?'نعم' :'لا' }}</th>
                            @endif
                        </tr>

                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
