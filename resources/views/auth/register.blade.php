<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Register</title>

    <!-- Styles -->
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body>
     <div id="app">
        <div class="container">
                <img src="{{ asset('/storage/' . app('settings')->logo) }}" style="margin: auto;display:block;width: 13%;">
                <h2 style="margin-bottom: 22px" class="text-center">@lang('lang.Welcome to ASU alumni Portal')</h2>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
            <div class="row" style="box-shadow: 0px 1px 5px 1px;
    padding: 15px;
    border-radius: 12px;">
            
                            <form method="POST" action="{{ route('student.register') }}" enctype="multipart/form-data" >
                                @csrf
                                <div class="card">
                                    <p>Personal Information:</p>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                            @error('name')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                                <label for="national_id" class="col-md-4 col-form-label text-md-right">national ID</label>
                                                <input id="national_id" type="text" class="form-control @error('national_id') is-invalid @enderror" required name="national_id" value="{{ old('national_id') }}"  autocomplete="national_id" autofocus>
                                                @error('national_id')
                                                    <span class="invalid-feedback text-danger" role="alert">
                                                        <strong>* {{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                                <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                            @error('email')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="national_id_pic" class="col-md-4 col-form-label text-md-right">National ID Image</label>
                                            <input accept="image/*" id="national_id_pic" type="file" class="form-control @error('national_id_pic') is-invalid @enderror" name="national_id_pic" value="{{ old('national_id_pic') }}" required>
                                            @error('national_id_pic')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label for="profile_pic" class="col-md-4 col-form-label text-md-right">Profile Image</label>

                                            <input accept="image/*" id="profile_pic" type="file" class="form-control @error('profile_pic') is-invalid @enderror" name="profile_pic" value="{{ old('profile_pic') }}" >
                                            @error('profile_pic')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                <hr>

                                <div class="card">
                                    <p>Graduation Information</p>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                        <label for="faculty" class="col-md-4 col-form-label text-md-right">faculty</label>
                                            <select name="faculty" class="form-control" required >
                                                <option value="">Choose Faculty...</option>
                                                @foreach ($faculties as $faculty)
                                                    <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('faculty')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    
                                        <div class="col-md-6">
                                            <label for="field" class="col-md-4 col-form-label text-md-right" >Field</label>
                                            <input type="text" name="field" class="form-control">
                                            @error('field')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="graduation_year" class="col-md-4 col-form-label text-md-right">Graduation Year</label>
                                            <input id="graduation_year" type="number" class="form-control @error('graduation_year') is-invalid @enderror" name="graduation_year" value="{{ old('graduation_year') }}" required autocomplete="graduation_year">
                                            @error('graduation_year')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
        
                                        <div class="col-md-6">
                                        <label for="grade" class="col-md-4 col-form-label text-md-right">Grade</label>
                                            <select name="grade" class="form-control">
                                                <option value="">Choose Grade</option>
                                                <option value="Excellent">Excellent</option>
                                                <option value="Very Good">Very Good</option>
                                                <option value="Good">Good</option>
                                                <option value="Fair">Fair</option>
                                            </select>
                                            @error('grade')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                
                                <div class="card">
                                <p>Work Experience</p>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="current_job" class="col-md-4 col-form-label text-md-right">Current Job</label>
                                            <input id="current_job" type="text" class="form-control @error('current_job') is-invalid @enderror" name="current_job" value="{{ old('current_job') }}" autocomplete="current_job">
                                            @error('current_job')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="organization" class="col-md-4 col-form-label text-md-right">Organization</label>

                                            <input id="organization" type="text" class="form-control @error('organization') is-invalid @enderror" name="organization" value="{{ old('organization') }}"  autocomplete="organization">
                                            @error('organization')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label for="profile_pic" class="col-md-4 col-form-label text-md-right">CV</label>
                                            <input id="cv" accept="application/pdf" type="file" class="form-control @error('cv') is-invalid @enderror" name="cv" value="{{ old('cv') }}" >
                                            @error('cv')
                                                <span class="invalid-feedback text-danger" role="alert">
                                                    <strong>* {{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>      
                                </div>
                                <hr>
                                <div class="form-group row">

                                    <div class="col-md-6">
                                        <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                        @error('password')
                                            <span class="invalid-feedback text-danger" role="alert">
                                                <strong>* {{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>
                                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                    </div>
                                </div>

                                <div class="mb-0 form-group row" style="display: flex; justify-content:center">
                                    <div class="col-md-1 offset-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('Register') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        

                

            </div>
        </div>


    </div> 


</body>

</html>
