<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Student;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport ;
use App\Mail\AlumniMail;
use Illuminate\Support\Facades\Mail;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $data = Student::with('user')->listRegisterRequests()->get();
        return view('basicdata::alumni.index',compact('data'));
    }

    public function approve($id)  {
        $data = Student::with('user','faculty')->findOrFail($id);
        $data->update([
            'approved'=> 1
        ]);
        Mail::to($data->user->email)->send(new AlumniMail('your account has been approved' , $data)) ;
        return redirect()->back()->with('success','student Approved') ;
    }

    public function reject(Request $request, $id)  {
        $data = Student::with('user','faculty')->findOrFail($id);
        $data->update([
            'approved'=> 2 ,
            'rejection_message' => $request->message
        ]);
        Mail::to($data->user->email)->send(new AlumniMail($request->message , $data)) ;
        return redirect()->back()->with('success','student rejected') ;
    }

    public function import() {
        return view('basicdata::alumni.import-alumni-data') ;
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('excel'));
            return back()->with('success', 'تم الاستيراد بنجاح!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function showInfo($id)
    {
        $student = Student::with('user','faculty')->findOrFail($id);
        return view('basicdata::alumni.show',['student'=>$student]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */

    public function viewAll()
    {
        $data = Student::with('user','faculty')->get() ;
        return view('basicdata::alumni.viewAll',compact('data'));
    }

    public function viewRejectedRequests()
    {
        $data = Student::with('user','faculty')->whereApproved(2)->get() ;
        return view('basicdata::alumni.viewRejectedRequests',compact('data'));
    }
    

    public function create()
    {
        return view('basicdata::create');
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


    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::edit');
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
