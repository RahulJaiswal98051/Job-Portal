<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SiteSettingController extends Controller
{
    public function siteSettings()
    {
        $jsonPath = storage_path('app/siteSetting.json');

        if (File::exists($jsonPath)) {
            $settings = json_decode(File::get($jsonPath), true);
        } else {
            $settings = [
                'site_name' => '',
                'site_logo' => '',
                'email' => '',
                'address' => '',
                'contact' => '',
                'facebook' => '',
                'twitter' => '',
                'instagram' => '',
                'linkedin' => ''
            ];
        }

        return view('dashboard.Admin.siteSetting', compact('settings'));
    }

    public function siteSettingsSubmit(Request $request)
    {
        $request->validate([
            'site_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
            'site_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'contact' => 'nullable|string|max:50',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
        ]);

        $jsonPath = storage_path('app/siteSetting.json');
        $existingSettings = [];
        
        if (File::exists($jsonPath)) {
            $existingSettings = json_decode(File::get($jsonPath), true);
        }

        $logoFilename = $existingSettings['site_logo'] ?? null;

        // If a new logo is uploaded, process and save it
        if ($request->hasFile('site_logo')) {
            $logo = $request->file('site_logo');
            $logoFilename = date('YmdHis') . "_" . $logo->getClientOriginalName();
            $logo->storeAs('siteLogo', $logoFilename, 'public');
        }

        $settings = [
            'site_logo' => $logoFilename,
            'site_name' => $request->input('site_name'),
            'email' => $request->input('email'),
            'address' => $request->input('address'),
            'contact' => $request->input('contact'),
            'facebook' => $request->input('facebook'),
            'twitter' => $request->input('twitter'),
            'instagram' => $request->input('instagram'),
            'linkedin' => $request->input('linkedin'),
        ];

        File::put($jsonPath, json_encode($settings, JSON_PRETTY_PRINT));

        return redirect()->route('site-settings')->with('success', 'Site settings updated successfully!');
    }
}
