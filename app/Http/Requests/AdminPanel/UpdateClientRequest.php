<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        $roles = Client::rules();
        $roles['password'] = 'nullable|min:8';
        $roles['confirm-password'] = 'nullable|same:password';
        $roles['name'] = 'required|string|unique:clients,name,' . $this->id;
        $roles['email'] .=  $this->id;
        $roles['phone'] .=  $this->id;
        return $roles;
    }

    public function messages()
    {
        return
            [
                'required' => __('validation.required'),
                'string' => __('validation.string'),
                'email' => __('validation.email'),
                'max' => __('validation.max'),
                'min' => __('validation.min'),
                'same' => __('validation.confirmed')
            ];
    }
}
