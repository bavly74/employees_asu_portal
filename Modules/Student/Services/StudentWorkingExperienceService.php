<?php 
namespace Modules\Student\Services ;
use Illuminate\Http\Request;
use App\Student;

class StudentWorkingExperienceService {

    public function store(Student $student , $data){
        $student->workingExperiences()->create($data) ;
        return redirect()->back()->with('success','working experience added successfully') ;
    }

}