<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Student;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Traits\UploadStudentImageTrait ;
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

    use RegistersUsers, UploadStudentImageTrait;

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
            'national_id' => ['required', 'max:14','unique:students'],
            'faculty' => ['required', 'numeric'] ,
            'graduation_year' => ['required', 'digits:4'],
            'current_job' => ['required', 'string'] ,
            'organization' => ['required', 'string'] ,
            'national_id_pic' => ['file', 'mimes:jpg,jpeg,png'] ,
            'profile_pic' => ['file', 'mimes:jpg,jpeg,png'] ,
            'cv'=> ['file', 'mimes:pdf'] ,
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'grade'=>['required','string'] ,
            'field'=>['required','string']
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
        try{
            DB::beginTransaction() ;
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role'=> 2,
                'password' => Hash::make($data['password']),
            ]);

            if ($data['national_id_pic']) {

                $national_id_pic_path = $this->uploadStudentImage($data['national_id_pic'], $data['national_id'], 'national_id') ;
            }

            if ($data['profile_pic']) {

                $profile_pic_path = $this->uploadStudentImage($data['profile_pic'], $data['national_id'], 'profile_pic') ;
            }

            if ($data['cv']) {

                $cv_path = $this->uploadStudentImage($data['cv'], $data['national_id'], 'cv') ;
            }
            Student::create([
                'user_id' => $user->id ,
                'faculty_id' => $data['faculty'] ,
                'graduation_year' => $data['graduation_year'] ,
                'national_id' => $data['national_id'] ,
                'current_job' => $data['current_job'] ,
                'organization' => $data['organization'] ,
                'grade' => $data['grade'] ,
                'field' => $data['field'] ,
                'national_id_pic' => $national_id_pic_path ,
                'profile_pic'=> $profile_pic_path ,
                'cv'=> $cv_path ,
            ]);
            DB::commit();
            return $user;
        }catch(\Exception $e){
            DB::rollBack() ;
           throw $e ;
        }
    }
}
