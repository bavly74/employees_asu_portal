<?php

namespace Modules\Basicdata\Http\Controllers;

use App\testimonial;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Basicdata\Http\Requests\TestimonailRequestUpdate;
use Modules\Basicdata\Http\Requests\testimonialRequest;

class TestmonialController extends Controller
{
    public $leader;

    private $platforms = [
        1 => 'Facebook',
        2 => 'Instagram',
        3 => 'Youtube',
        4 => 'Twitter',
        5 => 'Linkedin',
        6 => 'Telegram',
    ];

    public function __construct(testimonial $testmonial)
    {
        $this->leader = $testmonial;
    }

    public function create()
    {
        return view('basicdata::testmonials.create', [
            'platforms' => collect($this->platforms)->toArray()
        ]);
    }

    public function edit($id)
    {
        return view('basicdata::testmonials.edit', [
            'row' => $row = testimonial::findOrFail($id),
            'links' => $row->SocialLinks,
            'platforms' => collect($this->platforms)->toArray()
        ]);
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::testmonials.index', [
            'data' => $this->leader->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(testimonialRequest $request)
    {
        $data = $request->validated();

        $data['image'] = image_upload($request->file('image'), 'leaders');

        $data['created_by'] = Auth::user()->id;

        $row = testimonial::create($data);

        foreach ($request->links as $key => $link) {
            if ($request->links[$key]['key'] != null) {
                $row->SocialLinks()->create([
                        'key' => $request->links[$key]['key'],
                        'value' => $request->links[$key]['value']
                    ]);
            }
        }

    
        return redirect()->route('testmonial.index')->with('success', 'Record Was Created');
    }

    public function update(TestimonailRequestUpdate $request, $id)
    {
        $data = $request->validated();
        
        $row = testimonial::findOrFail($id);

        if ($request->has('image')) {
            Storage::delete('/public' . $row->image);
            $data['image'] = image_upload($request->file('image'), 'leaders');
        }
        
        $row->SocialLinks()->delete();

        foreach ($request->links as $key => $link) {
            if ($request->links[$key]['key'] != null) {
                $row->SocialLinks()->create([
                        'key' => $request->links[$key]['key'],
                        'value' => $request->links[$key]['value']
                    ]);
            }
        }

        $data['created_by'] = Auth::user()->id;

        $row->update($data);
       
        return redirect()->route('testmonial.index')->with('success', 'Record Was Updated');
    }

    public function delete($id)
    {
        $row = testimonial::findOrFail($id);

        $row->SocialLinks()->delete();

        Storage::delete('/public' . $row->image);

        $row->delete();

        return redirect()->route('testmonial.index')->with('error', 'Record Was Deleted');
    }
}
