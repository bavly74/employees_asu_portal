<?php

namespace Modules\Basicdata\Http\Requests;

use App\testimonial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class testimonialRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'required|image|max:1000|dimensions:max_width=352,max_height=325', // 1000 kb == 1MB
        ];

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
            $rules['body_en'] = 'required';
            $rules['name_en'] = 'required|unique:testimonials';
            $rules['position_en'] = 'required';
        }

        if ($langs->contains('ar')) {
            $rules['body_ar'] = 'required';
            $rules['position_ar'] = 'required';
            $rules['name_ar'] = 'required|unique:testimonials';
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
