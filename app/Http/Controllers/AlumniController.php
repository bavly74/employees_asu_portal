<?php

namespace App\Http\Controllers;
use App\Faculty;
use App\Student;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function index(Request $request) {
        $faculties = Faculty::all() ;
     $data = Student::with('user')->listActiveProfiles($request)->paginate() ;
        return view('alumni.index',compact('data','faculties')) ;
    }
}
