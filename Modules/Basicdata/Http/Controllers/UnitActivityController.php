<?php

namespace Modules\Basicdata\Http\Controllers;

use App\UnitActivity;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Support\Renderable;
use Modules\Basicdata\Http\Requests\UnitActivityRequest;
use Modules\Basicdata\Http\Requests\UnitActivityRequestUpdate;

class UnitActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index($id)
    {
        return view('basicdata::activity.index', [
            'data' => UnitActivity::where('unit_id', $id)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::activity.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(UnitActivityRequest $request, $id)
    {
        $data = $request->validated();

        $data['image'] = image_upload($request->file('image'), 'activity');
        
        $data['unit_id'] = $id;

        if ($request->has('banner_image')) {
            $data['banner_image'] = image_upload($request->file('banner_image'), 'activity');
        }

        $data['created_by'] = Auth::user()->id;

        UnitActivity::create($data);

        return redirect()->route('activity.index', $id)->with('success', 'Record Created');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('basicdata::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::activity.edit', [
            'row' => UnitActivity::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UnitActivityRequestUpdate $request, $id, $unit)
    {
        $data = $request->validated();

        $row = UnitActivity::find($id);

        if ($request->has('image')) {
            Storage::delete('/public' . $row->image);
            $data['image'] = image_upload($request->file('image'), 'activity');
        }

        if ($request->has('banner_image')) {
            Storage::delete('/public' . $row->banner_image);
            $data['banner_image'] = image_upload($request->file('banner_image'), 'activity');
        }

        $row->update($data);

        return redirect()->route('activity.index', $unit)->with('success', 'Record Updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function delete($id)
    {
        $row = UnitActivity::find($id);

        if (Str::of($row->banner_image)->substrCount('internal_bg.jpg') === 0) {
            Storage::delete('/public' . $row->banner_image);
        }

        Storage::delete('/public' . $row->image);

        $row->delete();

        return redirect()->back()->with('error', 'Record Deleted');
    }
}
