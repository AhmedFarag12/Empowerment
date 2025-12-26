<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Consultation;
use Illuminate\Foundation\Http\FormRequest;


class CreateConsultationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules =  Consultation::rules();
        $rules['dates'] = 'required|array';
        $rules['dates.*'] = 'required|date|after_or_equal:today';
        $rules['times'] = 'required|array';
        $rules['times.*'] = 'required|array';
        $rules['times.*.*'] = 'required|date_format:H:i';
        return $rules;
    }

}
