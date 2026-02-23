<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            // Encode array data (e.g., site_locations) as JSON
            if (is_array($value)) {
                $value = json_encode($value);
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return response()->json(['message' => 'Settings updated successfully.']);
    }

    public function store(Request $request)
    {

        // Handle Hero Image Upload
        if ($request->hasFile('hero_bg')) {
            $path = $request->file('hero_bg')->store('settings', 'public');
            Setting::updateOrCreate(['key' => 'hero_bg'], ['value' => $path, 'type' => 'image']);
            return response()->json(['message' => 'Hero background updated.', 'path' => Storage::url($path)]);
        }

        // Handle Logo Upload
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::updateOrCreate(['key' => 'site_logo'], ['value' => $path, 'type' => 'image']);
            return response()->json(['message' => 'Logo updated.', 'path' => Storage::url($path)]);
        }

        // General fallback for text
        return $this->update($request);
    }
}
