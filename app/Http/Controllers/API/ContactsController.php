<?php

namespace App\Http\Controllers\API;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactsController extends Controller
{
    public function index(){
        $contact = Contact::all();
        if(!$contact){
            return response()->json([
                'status'     => 'failed',
                'message'      => 'not found' ,
            ]);
        }
        return response()->json([
            'status'        => 'success',
            'contact'       => $contact,
        ], 200);
    }
}
