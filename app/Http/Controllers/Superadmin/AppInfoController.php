<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\WebSetting;
use Illuminate\Http\Request;

class AppInfoController extends Controller
{
    public function index()
    {
        $appVersion = WebSetting::get('app_version', 'v1.0.0-Beta');
        $appChangelog = WebSetting::get('app_changelog', '');

        return view('superadmin.app-info', compact('appVersion', 'appChangelog'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_version' => 'required|string|max:50',
            'app_changelog' => 'nullable|string'
        ]);

        WebSetting::set('app_version', $request->app_version);
        WebSetting::set('app_changelog', $request->app_changelog);

        return back()->with('success', 'Informasi update dan versi aplikasi berhasil diperbarui.');
    }
}
