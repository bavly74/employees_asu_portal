<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Unit;
use App\UnitActivity;
use Carbon\Traits\Units;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Storage;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::units.index', [
            'units' => Unit::get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create($id = null)
    {
        return view('basicdata::units.create', [
            'unit' => $id ? Unit::findOrFail($id) : false
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->all();

        if (!$request->unit) {
            $request->validate([
                'about_img' => 'required|image',
                'vision_img' => 'required|image',
                'obj_image' => 'required|image'
            ]);
        }
        if ($request->has('about_img')) {
            $aboutImg = image_upload($request->file('about_img'), 'units');
            $data['about_img'] = $aboutImg;
        }
        
        if ($request->has('vision_img')) {
            $visionImg = image_upload($request->file('vision_img'), 'units');
            $data['vision_img'] = $visionImg;
        }

        if ($request->file('obj_image')) {
            $objImage = image_upload($request->file('obj_image'), 'units');
            $data['objectives_img'] = $objImage;
        }

        unset($data['obj_image']);
        $data['created_by'] = auth()->id();
        if (!$request->unit) {
            unset($data['unit']);
            Unit::create($data);
        } else {
            unset($data['unit']);
            Unit::find($request->unit)
            ->update($data);
        }

        return response()->json([
            'msg' => 'success',
        ]);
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
    public function delete($id)
    {
        $row = Unit::findOrFail($id);

        Storage::delete('/public' . $row->about_img);
        Storage::delete('/public' . $row->vision_img);
        Storage::delete('/public' . $row->objectives_img);
        UnitActivity::where('unit_id', $id)->delete();
        $row->delete();

        return redirect()->back()->with('error', 'Unit Was Deleted');
    }
}
