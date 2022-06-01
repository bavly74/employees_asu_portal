<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Unit;
use App\UnitActivity;
use Carbon\Traits\Units;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Support\Renderable;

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
            'unit' => $id ? Unit::findOrFail($id) : "s"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = [];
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
        if (!$request->unit) {
            Unit::create(array_merge([
                'name_en' => $request->name_en,
                'name_ar' => $request->name_ar,
                'small_name' => Str::slug($request->small_name),
                'about_en' => $request->about_en,
                'about_ar' => $request->about_ar,
                'structure_en' => $request->structure_en,
                'structure_ar' => $request->structure_ar ?? null,
                'vision_en' => $request->vision_en,
                'vision_ar' => $request->vision_ar,
                'mission_en' => $request->mission_en,
                'mission_ar' => $request->mission_ar,
                'objectives_en' => $request->objectives_en,
                'objectives_ar' => $request->objectives_ar ?? null,
                'created_by' => auth()->id()
            ], $data));
        } else {
            Unit::find($request->unit)
            ->update(array_merge([
                'name_en' => $request->name_en,
                'name_ar' => $request->name_ar,
                'small_name' => Str::slug($request->small_name),
                'about_en' => $request->about_en,
                'about_ar' => $request->about_ar,
                'structure_en' => $request->structure_en,
                'structure_ar' => $request->structure_ar ?? null,
                'vision_en' => $request->vision_en,
                'vision_ar' => $request->vision_ar,
                'mission_en' => $request->mission_en,
                'mission_ar' => $request->mission_ar,
                'objectives_en' => $request->objectives_en,
                'objectives_ar' => $request->objectives_ar ?? null,
            ], $data));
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
