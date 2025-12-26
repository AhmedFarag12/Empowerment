<?php

namespace App\Http\Requests\API;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;


class UpdateProfileRequest extends FormRequest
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

        $rules = ['name' => 'sometimes|string|max:255'];
        $rules['email'] = 'sometimes|email|unique:clients,email,' . auth('client')->user()->id;
        $rules['phone'] = 'sometimes|string|min:11|max:11|regex:/^01[0125][0-9]{8}$/|unique:clients,phone,' . auth('client')->user()->id;
        $rules['image'] = 'sometimes|required|image|mimes:png,jpg,jpeg|max:2048';
        return $rules;
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first(),
            ], 422)
        );
    }
}
