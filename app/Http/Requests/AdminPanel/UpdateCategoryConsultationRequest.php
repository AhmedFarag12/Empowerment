<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Category;
use App\Models\CategoryConsultation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryConsultationRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = CategoryConsultation::rules();
        return $rules;
    }
}
