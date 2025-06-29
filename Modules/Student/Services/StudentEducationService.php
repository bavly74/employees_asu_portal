<?php 
namespace Modules\Student\Services ;
use Illuminate\Http\Request;
use App\Student;

class StudentEducationService {

    public function store(Student $student , $data){
        $student->Education()->create($data) ;
        return redirect()->back()->with('success','education added successfully') ;
    }

}