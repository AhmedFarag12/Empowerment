<?php

namespace App\Http\Controllers\AdminPanel;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\ContactsRequest;
use App\Models\Contact;

class ContactsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:update contacts')->only('edit', 'update');
    }

    public function edit(Request $request)
    {
        $contact = Contact::first();
        if (!$contact) {
            $contact = new Contact();
        }
        return view('AdminPanel.contacts.edit', get_defined_vars());
    }


    public function update(ContactsRequest $request)
    {
        // $contact = Contact::first();
        // $contact->update($request->validated());
        // return redirect()->route("contacts.edit")->with("success", __('lang.success'));


        $contact = Contact::first();
        if (!$contact) {

            $contact = new Contact();
            $contact->fill($request->all());
            $contact->save();
        }

        $contact->update($request->validated());
        return redirect()->route("contacts.edit")->with("success", __('lang.success'));
    }
}
