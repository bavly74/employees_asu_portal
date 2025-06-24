<?php

namespace Modules\Student\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Student ;
use App\User ;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Modules\Student\Http\Requests\UpdateStudentProfileRequest ;
use Illuminate\Support\Facades\DB;
use App\Traits\UploadStudentImageTrait ;
use Modules\Student\Services\StudentService;
class StudentController extends Controller
{
    use AuthorizesRequests , UploadStudentImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('student::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('student::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(Student $student)
    {
        $this->authorize('view', $student);

        $student->load('user', 'faculty');

        return view('student::profile.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Student $student)
    {
        $faculties = DB::table('faculties')->get();
        $this->authorize('edit',$student);
        $student->load('user','faculty') ;
        return view('student::profile.edit',compact('student','faculties'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateStudentProfileRequest $request, Student $student, StudentService $studentService)
    {
        $data = $request->validated();
        $this->authorize('edit',$student);
        $student->load('user','faculty') ;
        return $studentService->updateStudent($student, $request , $data);

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function updateProfileStatus()
    {
        $status = auth()->user()->student->is_profile_published ;
        Student::findOrFail(auth()->user()->student->id)->update([
            'is_profile_published' => !$status 
        ]);
        return redirect()->back()->with('success','status updated') ;
    }
}
