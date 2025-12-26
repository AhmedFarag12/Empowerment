<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Research;
use Illuminate\Foundation\Http\FormRequest;

class UpdateResearchRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Research::rules();
        $rules['file'] .= 'nullable';

        return $rules;
    }
}
