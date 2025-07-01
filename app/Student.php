<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Faculty ;
use App\User;
use App\WorkingExperience ;
use App\Education ;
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

    public function Education(){
        return $this->hasMany(Education::class,'student_id') ;
    }

    public function scopeListRegisterRequests($query) {
        return $query->where('approved',0) ;
    }
    
    public function scopeListActiveProfiles($query, $filters)
    {
        return $query->where('is_profile_published', 1)
            ->where('approved', 1)
            ->when($filters['faculty'] ?? null, function ($q, $faculty) {
                $q->where('faculty_id', $faculty);
            })
            ->when($filters['graduation_year'] ?? null, function ($q, $year) {
                $q->where('graduation_year', $year);
            })
            ->when($filters['current_job'] ?? null, function ($q, $job) {
                $q->where('current_job', 'like', "%$job%");
            })
            ->when($filters['name'] ?? null, function ($q, $name) {
                $q->whereHas('user', function ($query) use ($name) {
                    $query->where('name', 'like', "%$name%");
                });
            });
    }
}
