<?php

namespace App\Http\Controllers\API;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;



class ContatcUsController extends Controller
{
    public function contactUs( Request $request )
    {
        $rules = [
            'username' => 'required',
            'email'    => 'required|email',
            'title'    => 'required',
            'message'  => 'required',
            'phone'    => 'required',
            'country'  => 'required',
            'city'     => 'required',
            'type'     => 'required|in:inquiry,request,complaint'
        ];

        $messages = [
            'username.required' => __('lang.username-required'),
            'email.required'    => __('lang.email-required'),
            'email.email'       => __('lang.email-invalid'),
            'title.required'    => __('lang.title-required'),
            'message.required'  => __('lang.message-required'),
            'type.required'     => __('lang.type-required'),
            'type.in'           => __('lang.invalid-type')
        ];

        // Validate the request
        $validator = Validator::make($request->all(), $rules, $messages);

        // Handle validation errors
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Create a new ContactUs entry
        $data = ContactUs::create([
            'username' => $request->username,
            'email'    => $request->email,
            'title'    => $request->title,
            'message'  => $request->message,
            'phone'    => $request->phone,
            'country'  => $request->country,
            'city'     => $request->city,
            'type'     => $request->type
        ]);

        // Return success response
        return response()->json([
            'status'   => 'success',
            'data'     => $data,
            'message'  => __('lang.contact-added')
        ], 200);
    }
}
