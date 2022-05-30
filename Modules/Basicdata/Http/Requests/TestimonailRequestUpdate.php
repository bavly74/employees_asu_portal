<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class TestimonailRequestUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'nullable|image|max:1000|dimensions:max_width=352,max_height=325', // 1000 kb == 1MB
        ];

        $langs = config('supported.langs');

        $id = request()->route('id');

        if ($langs->contains('en')) {
            $rules['body_en'] = 'required';
            $rules['name_en'] = ['required' , Rule::unique('testimonials')->ignore($id)];
            $rules['position_en'] = 'required';
        }

        if ($langs->contains('ar')) {
            $rules['body_ar'] = 'required';
            $rules['position_ar'] = 'required';
            $rules['name_ar'] = ['required' , Rule::unique('testimonials')->ignore($id)];
        }

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
