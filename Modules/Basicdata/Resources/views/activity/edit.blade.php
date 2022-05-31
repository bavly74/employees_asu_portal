@extends('basicdata::layouts.master')
@section('title' , 'Edit Activity')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Activity</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href={{ route('activity.index' , ['id'=> request()->route('id')]) }}>
                            <span>Activity</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Activity</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Activity</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">

            <div class="col-md-12">
                <div class="box-register">
                    <form
                        action="{{ route('activity.update' , ['id' => $row->id , 'unit' => request()->route('unit')]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Activity
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <textarea class="form-control resize-none news_title" name="name_en" cols="5"
                                        rows="5" v-model="news_title" maxlength="275"
                                        required>{{ $row->name_en }}</textarea>
                                    <div class="word-counter">
                                        <span class="typed" :class="{'text-red-700' : checkTitleCountWords}">@{{
                                            news_title.length }}</span>
                                        / 275
                                    </div>
                                    <x-has-error error="name_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <textarea class="form-control resize-none news_title_ar" name="name_ar"
                                        required="required" cols="5" rows="5" v-model="news_ar_title"
                                        maxlength="275">{{ $row->name_ar }}</textarea>
                                    <div class="word-counter">
                                        <span class="typed" :class="{'text-red-700' : checkArTitleCountWords}">@{{
                                            news_ar_title.length }}</span>
                                        / 275
                                    </div>
                                    <x-has-error error="name_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="ckeditor form-control" cols="10" rows="10"
                                        name="body_en">{!! $row->body_en !!}</textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="ckeditor form-control" cols="10" rows="10" name="body_ar"
                                        required="required">{!! $row->body_ar !!}</textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Tags [English]:</label>
                                <input type="text" class="form-control" name="tags_en"
                                    placeholder="keyword one,keyword two, ...etc" value="{{ $row->tags_en }}" required>
                                <x-has-error error="tags_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Tags [Arabic]:</label>
                                <input type="text" class="form-control" name="tags_ar"
                                    placeholder="keyword one,keyword two, ...etc" required="required"
                                    value="{{$row->tags_ar }}">
                                <x-has-error error="tags_ar" />
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Description [For SEO] (English):</label>
                                <textarea class="form-control" placeholder="A short description for search engins"
                                    cols="8" rows="4" name="desc_seo_en" required>{{ $row->desc_seo_en }}</textarea>
                                <x-has-error error="desc_seo_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Description [For SEO] (Arabic):</label>
                                <textarea class="form-control" placeholder="A short description for search engins"
                                    cols="8" rows="4" name="desc_seo_ar"
                                    required="required">{{ $row->desc_seo_ar }}</textarea>
                                <x-has-error error="desc_seo_ar" />
                            </div>
                            @endhasLocale
                            <div class="form-group">
                                <x-image-modal image="{{ $row->image }}" />
                            </div>
                            <div class="form-group">
                                <label>Activity Image</label>
                                <input type="file" name="image" class="dropify" accept=".png,.jpeg,.jpg">
                                <x-has-error error="image" />
                            </div>
                            <div class="form-group">
                                <x-image-modal image="{{ $row->banner_image }}" />
                            </div>
                            <div class="form-group">
                                <label>Banner Image</label>
                                <input type="file" name="banner_image" class="dropify" accept=".png,.jpeg,.jpg">
                                <x-has-error error="banner_image" />
                            </div>
                            <div class="form-actions">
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