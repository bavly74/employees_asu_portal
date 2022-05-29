<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Achievement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Support\Renderable;

class AchievementController extends Controller
{
    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::achievements.create', [
            'images' => Achievement::get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|max:1000',
        ]);

        // previous images

        if (Achievement::get()->count() == 0) {
            foreach ($request->file('images') as $image) {

                // change file name
                Achievement::create([
                    'image' => image_upload($image, 'achievements'),
                ]);
            }
        } else {

            // get stored images id

            $storedImages = [];

            foreach (Achievement::getGalleryIds() as $id) {
                $storedImages[] = $id->id;
            }

            // get preloaded images

            $preloaded = $request->preloaded;

            // compare two arrays to know what has changed

            $diffArray = collect($storedImages)->diff($preloaded);

            // if there was differnece in array then delete images in preoloaded array

            if ($diffArray->count() > 0) {
                foreach ($diffArray as $row) {
                    $rowObject = Achievement::find($row);
                    // delete this row
                    Storage::delete('/public' . $rowObject->image);

                    $rowObject->delete();
                }
            }

            // upload new images if exists
            if ($request->has('images')) {
                foreach ($request->file('images') as $image) {
                    Achievement::create([
                        "image" => image_upload($image, 'achievements'),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Achievements Images Were Updated');
    }

    public function getImages()
    {
        return response()->json(Achievement::getGalleryImages());
    }
}
