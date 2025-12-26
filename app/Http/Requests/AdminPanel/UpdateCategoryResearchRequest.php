<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\CategoryResearch;
use App\Models\Research;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryResearchRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = CategoryResearch::rules();
        return $rules;
    }
}
