<?php

namespace App;
use App\Student;
use Illuminate\Database\Eloquent\Model;

class WorkingExperience extends Model
{
    protected $guarded=[] ;
    public function student() {
        return $this->belongsTo(Student::class,'student_id');
    }
}
