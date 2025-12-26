<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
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
        $rules =  Page::rules();
        $rules['alt_image'] = 'sometimes|image|mimes:jpg,jpeg,png|max:2048';
        $rules['meta_title'] = 'sometimes|string';
        $rules['meta_description'] = 'sometimes|string';
        $rules['meta_keywords'] = 'sometimes|string';

        return $rules;
    }
}
