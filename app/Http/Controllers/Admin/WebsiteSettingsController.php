<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteSettingsController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::pluck('value', 'key');

        return view('dashboard.website-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'banner_small_heading' => 'nullable|string|max:255',
            'banner_heading' => 'nullable|string|max:255',
            'banner_description' => 'nullable|string',
            'banner_button_text' => 'nullable|string|max:255',
            'banner_button_url' => 'nullable|string|max:2048',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'banner_image') {
                if ($request->hasFile('banner_image')) {
                    $value = $request->file('banner_image')
                        ->store('website', 'public');
                } else {
                    continue;
                }
            }

            WebsiteSetting::setValue($key, $value);
        }

        return redirect()
            ->route('admin.website-settings.index')
            ->with('success', 'Website settings updated successfully!');
    }
}
