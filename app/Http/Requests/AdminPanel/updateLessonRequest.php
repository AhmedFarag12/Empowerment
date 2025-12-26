<?php

namespace App\Http\Requests\AdminPanel;


use App\Models\Lesson;
use Illuminate\Foundation\Http\FormRequest;

class updateLessonRequest extends FormRequest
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

        $rules = Lesson::rules();
        return $rules;
    }
}
