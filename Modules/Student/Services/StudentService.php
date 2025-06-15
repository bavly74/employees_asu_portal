<?php
namespace Modules\Student\Services;

use App\Student;
use Illuminate\Http\Request;
use App\Traits\UploadStudentImageTrait;
use Illuminate\Support\Facades\DB ;
class StudentService {
 use UploadStudentImageTrait ;
 public function updateStudent(Student $student , $request , $data)  {

        if ($request->file('national_id_pic')) {
            $national_id_path = $this->uploadStudentImage(
                $request->file('national_id_pic'),
                $request->national_id,
                'national_id'
            );
        }


        if ($request->file('profile_pic')) {
            $profile_pic_path = $this->uploadStudentImage(
                $request->file('profile_pic'),
                $request->national_id,
                'profile_pic'
            );
        }


        if ($request->file('cv')) {
            $cv_path = $this->uploadStudentImage(
                $request->file('cv'),
                $request->national_id,
                'cv'
            );
        }


        try{
            DB::beginTransaction();
            $student->user->update([
                'name'=>$data['name'] ,
                'email'=>$data['email']
            ]);

            $student->update([
                'national_id' => $data['national_id'] ,
                'graduation_year' => $data['graduation_year'] ,
                'current_job' => $data['current_job'] ,
                'organization' => $data['organization'] ,
                'faculty_id' => $data['faculty'] ,
                'grade' => $data['grade'] ,
                'field' => $data['field'] ,
                'national_id_pic'  =>   $national_id_path ?? $student->national_id_pic,
                'profile_pic'      =>  $profile_pic_path ?? $student->profile_pic,
                'cv'               => $cv_path ?? $student->cv,
            ]);
            DB::commit();
           return redirect()->back()->with('success','profile updated successfully') ;
        }catch(\Exception $e){
            DB::rollBack() ;

            return redirect()->back()->with('error', $e->getMessage());
        }
 }
}
