<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function edit()
    {
        $setting = SystemSetting::first();

        return view('admin.settings.whatsapp', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'wa_api_url' => 'nullable|string',
            'wa_api_key' => 'nullable|string',
            'wa_sender'  => 'nullable|string'
        ]);

        SystemSetting::updateOrCreate(
            ['id' => 1],
            $data
        );

        return back()->with('success','WhatsApp API berhasil disimpan.');
    }
}