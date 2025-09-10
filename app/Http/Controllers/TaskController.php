<?php

namespace App\Http\Controllers;

use App\Task;
use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TaskExport;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('status', 'waiting')->latest()->get();

        return view("basicdata::task.index")->with("tasks", $tasks);
    }
    // Approve posts
    public function index2()
    {
        $tasks = Task::where("status", '=', "1")->get();
        return view("basicdata::task.indexapprove")->with("tasks", $tasks);
    }
    // Refuse posts
    public function index3()
    {
        $tasks = Task::where("status", '=', "0")->get();
        return view("basicdata::task.indexRefuse")->with("tasks", $tasks);
    }

    public function create()
    {
        return view("informedconsentdata");
    }

    public function store(Request $request)
    {
        $request->validate([
            "fullNameAr" => "required",
            "fullNameEn" => "required",
            "notionalId" => "required|min:14|max:14",
            "workStation" => "required",
            "email" => "required|email",
            "phone" => "required|min:11|max:11",
            "whatsAppNumber" => "required|min:11|max:11",
            "educationdegree" => "required",
            "mejor" => "required",
            "mejor2" => "required",
            "joinDate" => "required",
            "reashrchType" => "required",
            "GPA" => "nullable|numeric",
            "reasarchNameAr" => "required",
            "reasarchNameEn" => "required",
            "superNameAr" => "required",
            "orgSuperName" => "required",
            "superAssestNameEn" => "required",
            "orgnizationName" => "required",
            'published'=>'min:0|max:1'
	    // "requiredApprovals" => "required|numeric"
	]);
        $year = date('y');
        $month = date('m');
        $id = Task::orderBy('id', 'DESC')->first()->id + 1;
        $idInDigits = $id > 10 ? $id : '0' . $id;
        $approvalNumber = "{$year}.{$month}.{$idInDigits}";

        $task = new Task();
        $task->fullNameAr = $request->fullNameAr;
        $task->fullNameEn = $request->fullNameEn;
        $task->notionalId = $request->notionalId;
        $task->workStation = $request->workStation;
        $task->email = $request->email;
        $task->phone = $request->phone;
        $task->whatsAppNumber = $request->whatsAppNumber;
        $task->educationdegree = $request->educationdegree;
        $task->mejor = $request->mejor;
        $task->mejor2 = $request->mejor2;
        $task->joinDate = $request->joinDate;
        $task->reashrchType = $request->reashrchType;
        $task->GPA = $request->GPA ?? null;
        $task->reasarchNameAr = $request->reasarchNameAr;
        $task->reasarchNameEn = $request->reasarchNameEn;
        $task->superNameAr = $request->superNameAr;
        $task->orgSuperName = $request->orgSuperName;
        $task->superAssestNameEn = $request->superAssestNameEn;
        $task->orgnizationName = $request->orgnizationName;
        $task->numberOfApprove = $approvalNumber;
        $task->requiredApprovals  = $request->requiredApprovals;
        $task->approve_start_date = $request->approve_start_date ?? NULL;
        $task->approve_end_date = $request->approve_end_date ?? NULL;

        $task->education_type = $request->education_type;
        $task->education_start_date = $request->education_start_date;
        $task->education_end_date = $request->education_end_date;
        $task->published = $request->published;


        $task->save();

        return redirect()->back()->with("done", $approvalNumber);
    }

    public function show($id)
    {
        $item = Task::find($id);
        $start_date = $item->approve_start_date ? Carbon::parse($item->approve_start_date)->format('Y-m-d') : '';
        $end_date = $item->approve_end_date ? Carbon::parse($item->approve_end_date)->format('Y-m-d') : '';
        // $education_start_date = Carbon::parse($row->education_start_date)->format('Y-m-d');
        // $education_end_date = Carbon::parse($row->education_end_date)->format('Y-m-d');

        return view("basicdata::task.show",compact('item','start_date','end_date'));
    }

    public function approve($id)
    {
        $item = Task::find($id);
        $item->status = 1;
        $item->save();
        return redirect()->back()->with("done", "تم الموافقه علي الطلب");
    }
    public function refuseResult($id)
    {
        $item = Task::find($id);
        return view("basicdata::task.refuseResult")->with("item", $item);
    }

    public function refuse(Request $request, $id)
    {
        $item = Task::find($id);
        $item->status = 0;
        $item->refuseResult = $request->refuseResult;
        $item->save();
        return redirect()->route('task.index')->with("done", "تم رفض الطلب");
    }

    public function edit(int $id) {
    	$row = Task::findOrFail($id);
        $start_date = $row->approve_start_date ? Carbon::parse($row->approve_start_date)->format('Y-m-d') : NULL;
        $end_date = $row->approve_end_date ? Carbon::parse($row->approve_end_date)->format('Y-m-d') : NULL;
        // $education_start_date = Carbon::parse($row->education_start_date)->format('Y-m-d');
        // $education_end_date = Carbon::parse($row->education_end_date)->format('Y-m-d');

	return view('basicdata::task.edit',compact('row','start_date','end_date'));
    }

    public function update(Request $request , int $id) {
    
    
      $task = Task::findOrFail($id);


        $request->validate([
	"fullNameAr" => "required",
	"fullNameEn" => "required",
	"notionalId" => "required|min:14|max:14",
	 "workStation" => "required",
	 "email" => "required|email",
	 "phone" => "required|min:11|max:11",
	 "whatsAppNumber" => "required|min:11|max:11",
	 "educationdegree" => "required",
	 "mejor" => "required",
	 "mejor2" => "required",
	 "joinDate" => "required",
	 "reashrchType" => "required",
         "GPA" => "nullable|numeric",
	 "reasarchNameAr" => "required",
	 "reasarchNameEn" => "required",																						 
        "superNameAr" => "required",																						            
        "orgSuperName" => "required",
	 "superAssestNameEn" => "required",
	 "orgnizationName" => "required",
        'published'=>'min:0|max:1'
	//  "requiredApprovals" => "required|numeric"	
	]);


	 $task->fullNameAr = $request->fullNameAr;
         $task->fullNameEn = $request->fullNameEn;
         $task->notionalId = $request->notionalId;
         $task->workStation = $request->workStation;
         $task->email = $request->email;
	 $task->phone = $request->phone;
	 $task->whatsAppNumber = $request->whatsAppNumber;
	 $task->educationdegree = $request->educationdegree;
	 $task->mejor = $request->mejor;
	 $task->mejor2 = $request->mejor2;
	 $task->joinDate = $request->joinDate;
	 $task->reashrchType = $request->reashrchType;
	 $task->GPA = $request->GPA ?? null;
	 $task->reasarchNameAr = $request->reasarchNameAr;
	 $task->reasarchNameEn = $request->reasarchNameEn;
	 $task->superNameAr = $request->superNameAr;
	 $task->orgSuperName = $request->orgSuperName;
	 $task->superAssestNameEn = $request->superAssestNameEn;
	 $task->orgnizationName = $request->orgnizationName;
	 $task->requiredApprovals  = $request->requiredApprovals;
     $task->approve_start_date = $request->approve_start_date;
	 $task->approve_end_date  = $request->approve_end_date;
     
     $task->education_type = $request->education_type;
     $task->education_start_date = $request->education_start_date;
     $task->education_end_date = $request->education_end_date;
     $task->published = $request->published;
	 $task->save();

      return redirect()->back()->with("success", "Record Has Been Updated");

    
    }

    public function exportToExcel($status)
    {
        $data = Task::where('status', $status)->get();

        return Excel::download(new TaskExport($data), 'tasks.xlsx');
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();

        return redirect()->back()->with('error', 'Record Deleted');
    }
}
