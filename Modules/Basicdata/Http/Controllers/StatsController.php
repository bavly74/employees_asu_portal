<?php

namespace Modules\Basicdata\Http\Controllers;

use App\statistics;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Support\Renderable;

class StatsController extends Controller
{
    public $stat;

    public function __construct(statistics $statistics)
    {
        $this->stat = $statistics;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::stats.index', [
            'stats' => statistics::find(1),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'units' => 'nullable|numeric',
            'members' => 'nullable|numeric',
            'image' => 'nullable|image|max:5000|dimensions:max_width=1920,max_height=1080',
            'events' => 'nullable|numeric',
            'training' => 'nullable|numeric',
            'centers_count' => 'nullable|numeric',
            'staff_count' => 'nullable|numeric',
        ]);

        if ($request->has('image')) {
            $stat = $this->stat->first();

            $data['image'] = image_upload($request->file('image'), 'statistics');

            Storage::delete('/public' . $stat->image);
        }

        $this->stat->find(1)->update($data);

        return redirect()->route('stats.index')->with('success', 'Data has been Updated successfully');
    }
}
