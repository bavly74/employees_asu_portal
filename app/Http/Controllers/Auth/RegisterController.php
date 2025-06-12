<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Student;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    // protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function redirectTo()
    {
        if (auth()->user()->role == 2) {
            return RouteServiceProvider::STUDENT;
        }
        return RouteServiceProvider::HOME;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'national_id' => ['required', 'digits:14','unique:students'],
            'faculty' => ['required', 'numeric'] ,
            'graduation_year' => ['required', 'digits:4'],
            'current_job' => ['required', 'string'] ,
            'organization' => ['required', 'string'] ,
            'national_id_pic' => ['file', 'mimes:jpg,jpeg,png'] ,
            'profile_pic' => ['file', 'mimes:jpg,jpeg,png'] ,
            'cv'=> ['file', 'mimes:pdf'] ,
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role'=> 2,
            'password' => Hash::make($data['password']),
        ]);

        if ($data['national_id_pic']) {
            $file = $data['national_id_pic'];
            $extension = $file->getClientOriginalExtension();
            $fileName = $data['national_id'].  '_national_id_pic'  . '.' . $extension;
            $file->storeAs("public/uploads/students/national_id", $fileName);
            $national_id_pic_path = "/uploads/students/national_id/" . $fileName;
        }

        if ($data['profile_pic']) {
            $file = $data['profile_pic'];
            $extension = $file->getClientOriginalExtension();
            $fileName = $data['national_id']. '_profile_pic' . '.' . $extension; 
            $file->storeAs("public/uploads/students/profile_pic", $fileName);
            $profile_pic_path = "/uploads/students/profile_pic/" . $fileName;
        }

        if ($data['cv']) {
            $file = $data['cv'];
            $extension = $file->getClientOriginalExtension();
            $fileName = $data['national_id'].'_cv'. '.' . $extension; 
            $file->storeAs("public/uploads/students/cv", $fileName);
            $cv_path = "/uploads/students/cv/" . $fileName;
        }
        
        Student::create([
            'user_id' => $user->id ,
            'faculty_id' => $data['faculty'] ,
            'graduation_year' => $data['graduation_year'] ,
            'national_id' => $data['national_id'] ,
            'current_job' => $data['current_job'] ,
            'organization' => $data['organization'] ,
            'national_id_pic' => $national_id_pic_path ,
            'profile_pic'=> $profile_pic_path ,
            'cv'=> $cv_path ,
        ]);

        return $user;
    }
}
