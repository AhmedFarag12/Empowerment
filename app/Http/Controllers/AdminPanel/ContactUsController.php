<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactUsController extends Controller
{

    public function __construct()
    {

        $this->middleware('permission:View Contact-Us')->only('index');
        $this->middleware('permission:Create Contact-Us')->only('create', 'store');
        $this->middleware('permission:Update Contact-Us')->only('edit', 'update');
        $this->middleware('permission:Delete Contact-Us')->only('destroy');
    }

    public function index()
    {
        $messages = ContactUs::all();
        return view('AdminPanel.contact-us.index', compact('messages'));
    }

    public function destroy($id)
    {
        $message = ContactUs::findOrFail($id);
        $message->delete();
        return redirect()->back()->with('success', __('lang.message_deleted_successfully'));
    }


}
