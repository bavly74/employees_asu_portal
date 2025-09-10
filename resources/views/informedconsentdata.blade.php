@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
    <link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('/css/swiper-bundle.min.css') }}">
    <style>
        form {
            direction: rtl
        }
    </style>
@endsection

@section('title', 'استمارة الحصول علي الموافقة المستنيرة لإجراء بحث علمي')

@section('content')
    <div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
        <div class="breadcrumbs-inner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="page-title">استمارة الحصول علي الموافقة المستنيرة لإجراء بحث علمي</h1>
                        <ul>
                            <li>
                                <a class="active" href="{{ route('homePage') }}">
                                    @lang('lang.home')</a>
                            </li>
                            <li>استمارة الحصول علي الموافقة المستنيرة لإجراء بحث علمي</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <h1 class="text-center">استمارة الحصول علي الموافقة المستنيرة لإجراء بحث علمي
		</h1>
		<p class="text-center" style="color: crimson;">
		تنبيه هام: هذه الموافقة لا تعفي الباحث من الحصول على موافقة من مكان جمع البيانات
		</p>
        @if (Session::has('done'))
        <div class="alert alert-success">
            تم تسجيل البيانات بنجاح رقم التسجيل : 
            {{ Session::get('done') }}
        </div>
        @endif
        <form action="{{ route('task.store') }}" method="POST" novalidate>
            @csrf
            <div class="row flex-row text-right">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  أسم الباحث الرئيسي ( رباعي ) باللغة الإنجليزية <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" dir="rtl" name="fullNameEn" class="form-control" value="{{ old('fullNameEn') }}" required>
                        @error('fullNameEn')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  أسم الباحث الرئيسي ( رباعي ) باللغة العربية <i class="fa fa-exclamation-circle text-danger"></i>
                        </label>
                        <input type="text" name="fullNameAr" class="form-control" value="{{ old('fullNameAr') }}" required>
                        @error('fullNameAr')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  الرقم القومي للباحث الرئيسي <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="number" name="notionalId" class="form-control" value="{{ old('notionalId') }}" required>
                        @error('notionalId')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">جهة العمل <i class="fa fa-exclamation-circle text-danger"></i> </label>
                        <input type="text" name="workStation" class="form-control" value="{{ old('workStation') }}" required>
                        @error('workStation')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> الأيميل الرسمي التي سيتم عليه التواصل <i class="fa fa-exclamation-circle text-danger"></i> 
                        </label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  رقم التليفون <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="number" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  رقم الواتس أب <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="number" name="whatsAppNumber" class="form-control" value="{{ old('whatsAppNumber') }}" required>
                        @error('whatsAppNumber')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> الدرجة العلمية الحاصل عليها الباحث <i class="fa fa-exclamation-circle text-danger"></i> </label>
                        <input type="text" name="educationdegree" value="{{ old('educationdegree') }}" class="form-control" required>
                        @error('educationdegree')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  القسم الأكاديمي التابع له <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" name="mejor" class="form-control" value="{{ old('mejor') }}" required>
                        @error('mejor')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> التخصص الأكاديمي <i class="fa fa-exclamation-circle text-danger"></i> </label>
                        <input type="text" name="mejor2" class="form-control" value="{{ old('mejor2') }}" required>
                        @error('mejor2')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  سنة القيد <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" name="joinDate" data-mask="9999" value="{{ old('joinDate') }}" class="form-control" required>
                        @error('joinDate')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  نوع البحث <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <select name="reashrchType" class="form-control" required>
                            <option value="بروتوكول ماجستير">بروتوكول ماجستير </option>
                            <option value="بروتوكول دكتوراه">بروتوكول دكتوراه </option>
                            <option value="بحث مقتبس من رسالة الماجستير">بحث مقتبس من رسالة الماجستير </option>
                            <option value="بحث مقتبس من رسالة الدكتوراه">بحث مقتبس من رسالة الدكتوراه </option>
                            <option value="ابحاث ترقية">ابحاث ترقية </option>
                            <option value="مشروعات بحثية">مشروعات بحثية </option>
                            <option value="ابحاث حرة">ابحاث حرة </option>
                        </select>
                        @error('reashrchType')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> المعدل التراكمي (GPA) للباحث المقيد بالدراسات العليا </label>
                        <input type="number" name="GPA" value="{{ old('GPA') }}" class="form-control" required>
                        @error('GPA')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  أسم البحث باللغة العربية <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" name="reasarchNameAr" value="{{ old('reasarchNameAr') }}" class="form-control" required>
                        @error('reasarchNameAr')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  أسم البحث باللغة الإنجليزية <i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" name="reasarchNameEn" value="{{ old('reasarchNameEn') }}" class="form-control" required>
                        @error('reasarchNameEn')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> أسم المشرف الرئيسي (يكتب الاسماء باللغة الانجليزية)<i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" name="superNameAr" value="{{ old('superNameAr') }}" class="form-control" required>
                        @error('superNameAr')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> المؤسسة التابع لها المشرف الرئيسي <i class="fa fa-exclamation-circle text-danger"></i> </label>
                        <input type="text" name="orgSuperName" value="{{ old('orgSuperName') }}" class="form-control" required>
                        @error('orgSuperName')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">  أسم المشرف المساعد (يكتب الاسماء باللغة الانجليزية)<i class="fa fa-exclamation-circle text-danger"></i></label>
                        <input type="text" name="superAssestNameEn" value="{{ old('superAssestNameEn') }}" class="form-control" required>
                        @error('superAssestNameEn')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> المؤسسة التابع لها المشرف المساعد <i class="fa fa-exclamation-circle text-danger"></i> </label>
                        <input type="text" name="orgnizationName" value="{{ old('orgnizationName') }}" class="form-control" required>
                        @error('orgnizationName')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> تاريخ الموافقة المبدئية <i style="font-size:13px;"> ( يتم الحصول على تاريخ الموافقة المبدئية من سكرتير لجنة الاخلاقيات) </i></label>

                        <input type="date" name="approve_start_date" value="{{ old('approve_start_date') }}" class="form-control" >

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> تاريخ الموافقة النهائية <i style="font-size:13px;"> ( يتم الحصول على تاريخ الموافقة النهائية من سكرتير لجنة الاخلاقيات) </i></label>

                        <input type="date" name="approve_end_date" value="{{ old('approve_end_date') }}" class="form-control" >

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> نوع الدراسة <i style="font-size:13px;"> </i></label>

                        <input type="text" name="education_type" value="{{ old('education_type') }}" class="form-control" >
                        @error('education_type')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> اذكر تاريخ بداية الدراسة <i style="font-size:13px;"> </i></label>

                        <input type="text" name="education_start_date" value="{{ old('education_start_date') }}" class="form-control" >
                        @error('education_start_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> اذكر تاريخ نهاية الدراسة <i style="font-size:13px;">  </i></label>

                        <input type="text" name="education_end_date" value="{{ old('education_end_date') }}" class="form-control" >
                        @error('education_end_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> النشر <i style="font-size:13px;">  </i></label>

                        <select name="published" class="form-control" > 
                            <option value="1">نعم</option>    
                            <option value="0">لا</option>    

                        </select>
                        @error('published')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <!--
                 <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> الموافقات المطلوبة <i class="fa fa-exclamation-circle text-danger"></i> </label>
                        <input type="number" name="requiredApprovals" value="{{ old('requiredApprovals') }}" class="form-control" required>
                        @error('requiredApprovals')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
    -->
            </div>
            <button class="btn w-25 mx-auto btn-block btn-danger"> تسجيل </button>
        </form>
    </div>
@endsection
@section('js')
    <script src="{{ asset(mix('/js/app.js')) }}"></script>
    <script src="{{ asset('/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset(mix('/js/slider.js')) }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/inputmask.js') }}"></script>
    <script>
        jQuery.browser = {};
        (function () {
            jQuery.browser.msie = false;
            jQuery.browser.version = 0;
            if (navigator.userAgent.match(/MSIE ([0-9]+)\./)) {
                jQuery.browser.msie = true;
                jQuery.browser.version = RegExp.$1;
            }
        })();
    </script>
@endsection
