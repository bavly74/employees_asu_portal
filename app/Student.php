<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Faculty ;
use App\User;
class Student extends Model
{
    protected $guarded =[] ;

    public function user() {
        return $this->belongsTo(User::class,'user_id') ;
    }
    public function faculty() {
        return $this->belongsTo(Faculty::class,'faculty_id') ;
    }
}
