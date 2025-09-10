@extends('basicdata::layouts.master')
@section('title' , 'Edit Data')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
   <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="mainTitle" style="font-weight: 700;">Informed Consent Data</h1>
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
                                <span>Edit Data</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    <!-- end: PAGE TITLE -->

    <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="{{ route('task.update' , ['id' => $row->id]) }}"
                        method="POST" dir="rtl">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Data
                            </legend>
                            <div class="text-right">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  أسم الباحث الرئيسي ( رباعي ) باللغة الإنجليزية <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" dir="rtl" name="fullNameEn" class="form-control" value="{{ $row->fullNameEn }}" required>
                                        @error('fullNameEn')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  أسم الباحث الرئيسي ( رباعي ) باللغة العربية <i class="fa fa-exclamation-circle text-danger"></i>
                                        </label>
                                        <input type="text" name="fullNameAr" class="form-control" value="{{ $row->fullNameAr }}" required>
                                        @error('fullNameAr')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  الرقم القومي للباحث الرئيسي <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="number" name="notionalId" class="form-control" value="{{ $row->notionalId }}" required>
                                        @error('notionalId')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">جهة العمل <i class="fa fa-exclamation-circle text-danger"></i> </label>
                                        <input type="text" name="workStation" class="form-control" value="{{ $row->workStation }}" required>
                                        @error('workStation')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> الأيميل الرسمي التي سيتم عليه التواصل <i class="fa fa-exclamation-circle text-danger"></i> 
                                        </label>
                                        <input type="email" name="email" class="form-control" value="{{ $row->email }}" required>
                                        @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  رقم التليفون <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="number" name="phone" class="form-control" value="{{ $row->phone }}" required>
                                        @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  رقم الواتس أب <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="number" name="whatsAppNumber" class="form-control" value="{{ $row->whatsAppNumber }}" required>
                                        @error('whatsAppNumber')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> الدرجة العلمية الحاصل عليها الباحث <i class="fa fa-exclamation-circle text-danger"></i> </label>
                                        <input type="text" name="educationdegree" value="{{ $row->educationdegree }}" class="form-control" required>
                                        @error('educationdegree')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  القسم الأكاديمي التابع له <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" name="mejor" class="form-control" value="{{ $row->mejor }}" required>
                                        @error('mejor')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> التخصص الأكاديمي <i class="fa fa-exclamation-circle text-danger"></i> </label>
                                        <input type="text" name="mejor2" class="form-control" value="{{ $row->mejor2 }}" required>
                                        @error('mejor2')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  سنة القيد <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" name="joinDate" data-mask="9999" value="{{ $row->joinDate }}" class="form-control" required>
                                        @error('joinDate')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  نوع البحث <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <select name="reashrchType" class="form-control" required>
                                            <option value="بروتوكول ماجستير" {{$row->reashrchType == "بروتوكول ماجستير" ? 'selected' : '' }}>بروتوكول ماجستير </option>
                                            <option value="بروتوكول دكتوراه" {{$row->reashrchType == "بروتوكول دكتوراه" ? 'selected' : '' }}>بروتوكول دكتوراه </option>
                                            <option value="بحث مقتبس من رسالة الماجستير" {{$row->reashrchType == "بحث مقتبس من رسالة الماجستير" ? 'selected' : '' }}>بحث مقتبس من رسالة الماجستير </option>
                                            <option value="بحث مقتبس من رسالة الدكتوراه" {{$row->reashrchType == "بحث مقتبس من رسالة الدكتوراه" ? 'selected' : '' }}>بحث مقتبس من رسالة الدكتوراه </option>
                                            <option value="ابحاث ترقية" {{$row->reashrchType == "ابحاث ترقية" ? 'selected' : '' }}>ابحاث ترقية </option>
                                            <option value="مشروعات بحثية" {{$row->reashrchType == "مشروعات بحثية" ? 'selected' : '' }}>مشروعات بحثية </option>
                                            <option value="ابحاث حرة" {{$row->reashrchType == "ابحاث حرة" ? 'selected' : '' }}>ابحاث حرة </option>
                                        </select>
                                        @error('reashrchType')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> المعدل التراكمي (GPA) للباحث المقيد بالدراسات العليا </label>
                                        <input type="number" name="GPA" value="{{ $row->GPA }}" class="form-control">
                                        @error('GPA')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  أسم البحث باللغة العربية <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" name="reasarchNameAr" value="{{ $row->reasarchNameAr }}" class="form-control" required>
                                        @error('reasarchNameAr')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  أسم البحث باللغة الإنجليزية <i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" name="reasarchNameEn" value="{{ $row->reasarchNameEn }}" class="form-control" required>
                                        @error('reasarchNameEn')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> أسم المشرف الرئيسي (يكتب الاسماء باللغة الانجليزية)<i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" name="superNameAr" value="{{ $row->superNameAr }}" class="form-control" required>
                                        @error('superNameAr')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> المؤسسة التابع لها المشرف الرئيسي <i class="fa fa-exclamation-circle text-danger"></i> </label>
                                        <input type="text" name="orgSuperName" value="{{ $row->orgSuperName }}" class="form-control" required>
                                        @error('orgSuperName')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">  أسم المشرف المساعد (يكتب الاسماء باللغة الانجليزية)<i class="fa fa-exclamation-circle text-danger"></i></label>
                                        <input type="text" name="superAssestNameEn" value="{{ $row->superAssestNameEn }}" class="form-control" required>
                                        @error('superAssestNameEn')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> المؤسسة التابع لها المشرف المساعد <i class="fa fa-exclamation-circle text-danger"></i> </label>
                                        <input type="text" name="orgnizationName" value="{{ $row->orgnizationName }}" class="form-control" required>
                                        @error('orgnizationName')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                 <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> الموافقات المطلوبة <i class="fa fa-exclamation-circle text-danger"></i> </label>
                                        <input type="number" name="requiredApprovals" value="{{ $row->requiredApprovals }}" class="form-control" required>
                                        @error('requiredApprovals')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div> -->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> تاريخ الموافقة المبدئية <i style="font-size:13px;"> ( يتم الحصول على تاريخ الموافقة المبدئية من سكرتير لجنة الاخلاقيات) </i></label>

                                        <input type="date" name="approve_start_date" value="{{ $start_date }}" class="form-control" >

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""> تاريخ الموافقة النهائية <i style="font-size:13px;"> ( يتم الحصول على تاريخ الموافقة النهائية من سكرتير لجنة الاخلاقيات) </i></label>

                                        <input type="date" name="approve_end_date" value="{{ $end_date }}" class="form-control" >

                                    </div>
                                </div>


                                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> نوع الدراسة <i style="font-size:13px;"> </i></label>

                        <input type="text" name="education_type" value="{{ $row->education_type }}" class="form-control" >
                        @error('education_type')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> اذكر تاريخ بداية الدراسة <i style="font-size:13px;"> </i></label>

                        <input type="text" name="education_start_date" value="{{ $row->education_start_date }}" class="form-control" >
                        @error('education_start_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> اذكر تاريخ نهاية الدراسة <i style="font-size:13px;">  </i></label>

                        <input type="text" name="education_end_date" value="{{$row->education_end_date }}" class="form-control" >
                        @error('education_end_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for=""> النشر <i style="font-size:13px;">  </i></label>

                        <select name="published" class="form-control" > 
                            <option value="1" {{$row->published==1 ? 'selected' : ''}}>نعم</option>    
                            <option value="0"  {{$row->published==0 ? 'selected' : ''}}>لا</option>    

                        </select>
                        @error('published')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>
                            </div>
                            <div class="form-actions mr-3">
                                <button type="submit" class="btn btn-primary pull-right">
                                    Save <i class="fa fa-arrow-circle-right"></i>
                                </button>
                            </div>

                        </fieldset>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- end: YOUR CONTENT HERE -->

</div>
@endsection
