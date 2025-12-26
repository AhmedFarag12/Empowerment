<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class updateCategoryRequest extends FormRequest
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

        $rules = Category::rules();
        $rules['image'] = 'sometimes|image|mimes:png,jpg,jpeg';
        return $rules;
    }
}
