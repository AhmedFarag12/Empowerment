<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('AdminPanel.Authentication.login');
    }

    public function postLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth('web')->attempt($credentials)) {
            return redirect()->intended(route('dashboard'))->with('success', __('auth.success'));
        } else {
            return redirect()->back()->with('error', __('auth.failed'));
        }
    }

    public function logout()
    {
        auth('web')->logout();
        return redirect("/")->with('success', __('auth.success'));
    }
}
