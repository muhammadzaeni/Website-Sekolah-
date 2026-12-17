<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SchoolSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SchoolSetting::current();

        return view('admin.sekolah.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:150'],
            'nama_singkat' => ['nullable', 'string', 'max:100'],
            'nama_yayasan' => ['nullable', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_deskripsi' => ['nullable', 'string', 'max:2000'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:150'],
            'raport_url' => ['nullable', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'maps_embed_url' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'max:6144'],
            'reset_logo' => ['nullable', 'boolean'],
            'reset_hero' => ['nullable', 'boolean'],
        ]);

        if (! Schema::hasColumn('school_settings', 'raport_url')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        $setting = SchoolSetting::firstOrCreate([]);

        if ($request->boolean('reset_logo')) {
            MediaHelper::deleteUploaded($setting->logo_path);
            $data['logo_path'] = 'images/logo-sekolah.jpg';
        } elseif ($request->hasFile('logo')) {
            MediaHelper::deleteUploaded($setting->logo_path);
            $data['logo_path'] = MediaHelper::storeImage($request->file('logo'), 'sekolah');
        }

        if ($request->boolean('reset_hero')) {
            MediaHelper::deleteUploaded($setting->hero_image_path);
            $data['hero_image_path'] = 'images/halaman-sekolah.jpeg';
        } elseif ($request->hasFile('hero_image')) {
            MediaHelper::deleteUploaded($setting->hero_image_path);
            $data['hero_image_path'] = MediaHelper::storeImage($request->file('hero_image'), 'sekolah');
        }

        unset($data['logo'], $data['hero_image'], $data['reset_logo'], $data['reset_hero']);
        $setting->update($data);

        return back()->with('success', 'Identitas & tampilan sekolah berhasil diperbarui.');
    }
}
