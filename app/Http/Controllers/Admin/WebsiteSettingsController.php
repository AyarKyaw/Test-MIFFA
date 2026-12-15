<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

            'banner_images' => 'nullable|array',
            'banner_images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:10240',

            'existing_banner_images' => 'nullable|array',
            'existing_banner_images.*' => 'string',
        ]);

        // Save normal website settings
        foreach ([
            'banner_small_heading',
            'banner_heading',
            'banner_description',
            'banner_button_text',
            'banner_button_url',
            'phone',
            'email',
        ] as $key) {
            if (array_key_exists($key, $validated)) {
                WebsiteSetting::setValue($key, $validated[$key]);
            }
        }

        // Get previously saved images
        $oldImages = json_decode(
            WebsiteSetting::where('key', 'banner_images')->value('value') ?? '[]',
            true
        ) ?? [];

        // Get images remaining in the frontend
        $remainingImages = $request->input('existing_banner_images', []);

        // Only allow paths that were already saved
        $remainingImages = array_values(array_intersect($remainingImages, $oldImages));

        // Delete images removed from the frontend
        foreach ($oldImages as $oldImage) {
            if (!in_array($oldImage, $remainingImages, true)) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        // Upload new images ONCE
        if ($request->hasFile('banner_images')) {
            foreach ($request->file('banner_images') as $file) {
                $remainingImages[] = $file->store('website', 'public');
            }
        }

        // Save final image collection, including an empty array
        WebsiteSetting::setValue(
            'banner_images',
            json_encode(array_values($remainingImages))
        );

        // Clear legacy single-image setting
        $oldSingleImage = WebsiteSetting::where('key', 'banner_image')->value('value');

        if ($oldSingleImage) {
            Storage::disk('public')->delete($oldSingleImage);
        }

        WebsiteSetting::setValue('banner_image', '');

        return redirect()
            ->route('admin.home-banner.index')
            ->with('success', 'Website settings updated successfully!');
    }

}