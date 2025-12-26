<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\SettingsRequest;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:update settings')->only('edit', 'update');
    }

    public function edit()
    {
        $settings = Setting::first();
        return view("AdminPanel.settings.edit", get_defined_vars());
    }

    public function update(SettingsRequest $request)
    {
        $settings = Setting::first();
        $settings->update($request->validated());
        return redirect()->route("settings.edit")->with("success", __('lang.success'));
    }
}
