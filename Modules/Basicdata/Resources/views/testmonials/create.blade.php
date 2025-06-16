@extends('basicdata::layouts.master')
@section('title' , 'Add ESA Team')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Add ESA Team</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Add ESA Team</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Add ESA Team</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="{{ route('testmonial.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <fieldset class="mx-auto w-full p-4">
                            <legend>
                                Add ESA Team
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Name (English)</label>
                                    <input type="text" min="0" class="form-control" name="name_en"
                                        value="{{ old('name_en') ?? ''}}" required>
                                    <x-has-error error="name_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Name (Arabic)</label>
                                    <input type="text" min="0" class="form-control" name="name_ar"
                                        value="{{ old('name_ar') ?? '' }}" required>
                                    <x-has-error error="name_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Position (English)</label>
                                    <input type="text" min="0" class="form-control" name="position_en"
                                        value="{{ old('position_en') ?? '' }}">
                                    <x-has-error error="position_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Position (Arabic)</label>
                                    <input type="text" min="0" class="form-control" name="position_ar"
                                        value="{{ old('position_ar') ?? '' }}">
                                    <x-has-error error="position_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="form-control ckeditor" cols="10" rows="10" name="body_en">
                            {!! old('body_en') ?? '' !!}
                            </textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="form-control ckeditor" cols="10" rows="10" name="body_ar"
                                        >
                           {!! old('body_ar') ?? '' !!}   
                                </textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row" style="justify-content: flex-start;margin-bottom:-9px">
                                <div class="form-group">
                                    <button class="btn btn-success" onclick="addRow()" type="button">Add</button>
                                </div>
                            </div>
                            <div class="links">
                                <div class="link row flex">
                                    <div class="form-group">
                                        <label>Type</label>
                                        <select name="links[1][key]" class="form-control">
                                            <option value="" selected>Choose One</option>
                                            @foreach ($platforms as $key => $row)
                                            <option value="{{ $key }}">{{ $row }}</option>
                                            @endforeach
                                            <option value="mail">E-Mail</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Link (English)</label>
                                        <input type="text" value="#" name="links[1][value]" class="form-control">
                                    </div>
                                    <div class="col-lg-2" style="align-self: center">
                                        <button class="btn btn-danger" onclick="removeRow(event)"
                                            type="button">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Image (352 * 325)</label>
                                <input type="file" name="image" class="dropify" accept=".png,.jpeg,.jpg" required>
                                <x-has-error error="image" />
                            </div>
                            <div class="form-group col-lg-12">
                                <button class="btn btn-success pull-right">Save <i class="fa fa-save"></i></button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    function addRow() {
        
        const link = document.querySelector('.links .link').cloneNode(true);
        
        id = (Math.random() * 100).toFixed(3);
        
        link.querySelector('input').value = '';
        link.querySelector('select').value = '';
        
        link.querySelector('input').setAttribute('name' , `links[${id}][value]`);
        link.querySelector('select').setAttribute('name' , `links[${id}][key]`);

        document.querySelector('.links').append(link);
    }

    function removeRow(e) {
        if(document.querySelectorAll('.links .link').length > 1) {
            e.target.parentElement.parentElement.remove();
        }
    }
</script>
@endsection