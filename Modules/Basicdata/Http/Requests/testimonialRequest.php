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
            'image' => 'required|image|max:1000', // 1000 kb == 1MB
        ];

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
           
            $rules['name_en'] = 'required|unique:testimonials';
        }

        if ($langs->contains('ar')) {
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
