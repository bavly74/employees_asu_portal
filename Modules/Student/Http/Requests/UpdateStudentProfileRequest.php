<?php

namespace Modules\Student\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentProfileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore(auth()->user()->id)],
            'national_id' => ['required', 'digits:14',Rule::unique('students')->ignore(auth()->user()->student->id)],
            'faculty' => ['required', 'numeric'] ,
            'graduation_year' => ['required', 'digits:4'],
            'current_job' => ['required', 'string'] ,
            'organization' => ['required', 'string'] ,
            'grade'=>['required' ,'string'] ,
            'field'=>['required' ,'string'] ,
            'national_id_pic' => ['file', 'mimes:jpg,jpeg,png'] ,
            'profile_pic' => ['file', 'mimes:jpg,jpeg,png'] ,
            'cv'=> ['file', 'mimes:pdf,jpg,jpeg,png'] ,

        ];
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
