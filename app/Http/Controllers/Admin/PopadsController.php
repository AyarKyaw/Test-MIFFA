<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PopAd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PopadsController extends Controller
{
    public function index()
    {
        $popAds = PopAd::latest()->get();

        return view('dashboard.popads.index', compact('popAds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ], [
            'image.required' => 'Please select an advertisement image.',
            'image.mimes' => 'Only JPG, JPEG, PNG, WEBP, and GIF files are allowed.',
            'image.max' => 'The advertisement file must not exceed 10 MB.',
        ]);

        $path = $request->file('image')->store('pop-ads', 'public');

        PopAd::create([
            'image' => $path,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.popads.index')
            ->with('success', 'Popup advertisement added successfully.');
    }

    public function destroy(PopAd $popad)
    {
        Storage::disk('public')->delete($popad->image);

        $popad->delete();

        return redirect()
            ->route('admin.popads.index')
            ->with('success', 'Popup advertisement deleted successfully.');
    }

    public function toggleStatus(PopAd $popad)
    {
        $popad->update([
            'is_active' => !$popad->is_active,
        ]);

        return redirect()
            ->route('admin.popads.index')
            ->with('success', 'Advertisement status updated.');
    }
}
