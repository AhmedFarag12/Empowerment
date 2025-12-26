<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Consultation;
use App\Models\Research;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultationRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules() : array
    {
       $rules = Consultation::rules();

       $rules['image'] = 'sometimes|image|mimes:jpg,jpeg,png';
       $rules['dates'] = 'sometimes|array';
       $rules['dates.*'] = 'sometimes|date|after_or_equal:today';
       $rules['times'] = 'sometimes|array';
       $rules['times.*'] = 'sometimes|array';
       $rules['times.*.*'] = 'sometimes|date_format:H:i';

       return $rules;

    }
}
