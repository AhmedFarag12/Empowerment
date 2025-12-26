<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;


class NotificationController extends Controller
{

    public function showAll()
    {

        $notification = auth('client')->user()->notifications()->with('notifiable')->latest()->cursorPaginate($request->per_page ?? 10);

        $notificationCount = auth('client')->user()->notifications()->with('notifiable')->where('seen', '0')->count();

        return response()->json([
            'status' => 'success',
            'data' => $notification,
            'count' => $notificationCount,
        ], 200);
    }
    public function showNotification($id)
    {

        $notification = auth('client')->user()->notifications()->with('notifiable')->findOrFail($id);
        $notification->seen = '1';
        $notification->save();

        return response()->json([
            'status' => 'success',
            'data' => $notification,
        ], 200);
    }

    public function markAllRead()
    {
        auth('client')->user()->notifications()->where('seen', '0')->update(['seen' => '1']);

        return response()->json([
            'status' => 'success',
            'message' => __('lang.success'),
        ], 200);
    }

    public function deleteNotification($id)
    {
        auth('client')->user()->notifications()->where('id', $id)->delete();
        return response()->json([
            'status' => 'success',
            'message' => __('lang.success'),
        ], 200);
    }
}
