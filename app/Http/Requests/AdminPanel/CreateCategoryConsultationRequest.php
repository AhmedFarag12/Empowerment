<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\CategoryConsultation;
use Illuminate\Foundation\Http\FormRequest;

class CreateCategoryConsultationRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return CategoryConsultation::rules();
    }
}
