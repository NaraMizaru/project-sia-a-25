<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = CompanySetting::firstOrCreate([], [
            'company_name' => 'PT Maju Sejahtera',
            'app_name' => 'SIAK',
            'address' => 'Jl. Merdeka No. 123, Jakarta',
            'primary_color' => '#0d6efd',
        ]);

        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'app_name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'primary_color' => ['required', 'string', 'max:20'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg', 'max:2048'],
        ]);

        $setting = CompanySetting::firstOrFail();

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $setting->update($validated);

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Pengaturan perusahaan berhasil diperbarui.');
    }
}
