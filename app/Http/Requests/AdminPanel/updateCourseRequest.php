<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;

class updateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $rules = Course::rules();
        $rules['image']         = 'sometimes|image|mimes:jpg,jpeg,png';
        $rules['free_video']    = 'sometimes|mimetypes:video/mp4,video/x-msvideo,video/quicktime|max:20480';
        return $rules;

    }
}
