<?php

namespace App\Traits;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait UploadStudentImageTrait
{
    public function uploadStudentImage($image , $national_id , $folder)  {
           $file = $image ;
           $extension = $file->getClientOriginalExtension() ;
           $fileName =  $national_id.'.'.$extension ;
           $file->storeAs('public/uploads/students/'.$folder , $fileName) ;
           return "/uploads/students/" . $folder . "/" . $fileName ;
    }
}
