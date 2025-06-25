<?php

namespace Modules\Student\Http\Controllers;

use App\Student;
use App\WorkingExperience;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Modules\Student\Http\Requests\StudentAddWorkingExperienceRequest;
use Modules\Student\Services\StudentWorkingExperienceService;

class StudentWorkingExperienceController extends Controller
{
    use AuthorizesRequests ;
    
    protected $studentWorkingExperienceService ;
    public function __construct(StudentWorkingExperienceService $studentWorkingExperienceService)
    {
        $this->studentWorkingExperienceService = $studentWorkingExperienceService ;
    }

    public function index(Student $student)
    {
        $this->authorize('view',$student);
        $working_experiences = $student->workingExperiences ;
        return view('student::working-experience.index',compact('working_experiences'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create(Student $student)
    {
        $this->authorize('view',$student);
        return view('student::working-experience.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StudentAddWorkingExperienceRequest $request , Student $student)
    {
        $this->authorize('view', $student);
        $data = $request->validated() ;  
        return $this->studentWorkingExperienceService->store($student , $data) ;
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('student::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('student::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
