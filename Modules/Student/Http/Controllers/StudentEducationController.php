<?php

namespace Modules\Student\Http\Controllers;

use App\Education;
use App\Student;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Student\Http\Requests\StudentEducationRequest;
use Modules\Student\Services\StudentEducationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class StudentEducationController extends Controller
{
    use AuthorizesRequests;
    protected $studentEducationService ;
    public function __construct(StudentEducationService $studentEducationService) {
        $this->studentEducationService = $studentEducationService ;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Student $student)
    {
        $this->authorize('view', $student) ;
        $data = $student->education;
        return view('student::education.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create(Student $student)
    {
        $this->authorize('view',$student);
        return view('student::education.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StudentEducationRequest $request , Student $student)
    {
        $this->authorize('view', $student) ;
        $data = $request->validated() ;
        return $this->studentEducationService->store($student , $data);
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
