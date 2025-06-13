<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Faculty ;
use App\User;
use App\WorkingExperience ;
class Student extends Model
{
    protected $guarded =[] ;

    public function user() {
        return $this->belongsTo(User::class,'user_id') ;
    }
    public function faculty() {
        return $this->belongsTo(Faculty::class,'faculty_id') ;
    }

    public function workingExperiences(){
        return $this->hasMany(WorkingExperience::class,'student_id') ;
    }
}
