<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\NotificationRequest;
use App\Http\Traits\NotificationTrait;
use App\Models\AdminNotification;
use App\Models\Client;

class NotificationController extends Controller
{
    use NotificationTrait;
    public function __construct()
    {
        $this->middleware('permission:view notifications', ['only' => ['index']]);
        $this->middleware('permission:create notifications', ['only' => ['create', 'store']]);
        $this->middleware('permission:update notifications', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete notifications', ['only' => ['destroy']]);
    }
    public function index()
    {
        $notifications = AdminNotification::all();
        return view('AdminPanel.notification.index', get_defined_vars());
    }

    public function create()
    {
        $clients = Client::where('status', '1')->get();
        return view('AdminPanel.notification.create', get_defined_vars());
    }
    public function store(NotificationRequest $request)
    {
        $this->createNotification($request->validated());
        return redirect()->route('notification.index')->with('success', __('lang.created'));
    }

    public function destroy($id)
    {
        $notification = AdminNotification::find($id);
        $notification->delete();
        return redirect()->back()->with('success', __('lang.deleted'));
    }
}
