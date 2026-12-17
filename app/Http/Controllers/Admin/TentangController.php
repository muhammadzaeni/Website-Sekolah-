<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolHighlight;
use App\Models\SchoolSetting;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TentangController extends Controller
{
    public function index(): View
    {
        $setting = SchoolSetting::current();
        $highlights = SchoolHighlight::orderBy('tipe')->orderBy('urutan')->orderBy('id')->get();
        $statistikItems = $highlights->where('tipe', 'statistik')->values();
        $keunggulanItems = $highlights->where('tipe', 'keunggulan')->values();

        return view('admin.tentang.index', compact('setting', 'statistikItems', 'keunggulanItems'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tentang_judul' => ['required', 'string', 'max:200'],
            'tentang_subjudul' => ['nullable', 'string', 'max:200'],
            'tentang_deskripsi' => ['required', 'string', 'max:8000'],
            'sejarah_singkat' => ['nullable', 'string', 'max:5000'],
            'kepsek_nama' => ['nullable', 'string', 'max:150'],
            'kepsek_jabatan' => ['nullable', 'string', 'max:100'],
            'kepsek_sambutan' => ['nullable', 'string', 'max:5000'],
            'kepsek_foto' => ['nullable', 'image', 'max:4096'],
            'hapus_kepsek_foto' => ['nullable', 'boolean'],
        ]);

        $setting = SchoolSetting::firstOrCreate([]);

        if ($request->boolean('hapus_kepsek_foto')) {
            MediaHelper::deleteUploaded($setting->kepsek_foto_path);
            $data['kepsek_foto_path'] = null;
        } elseif ($request->hasFile('kepsek_foto')) {
            MediaHelper::deleteUploaded($setting->kepsek_foto_path);
            $data['kepsek_foto_path'] = MediaHelper::storeImage($request->file('kepsek_foto'), 'sekolah');
        }

        unset($data['kepsek_foto'], $data['hapus_kepsek_foto']);
        $setting->update($data);

        return back()->with('success', 'Profil Tentang Sekolah dan Sambutan Kepala Sekolah berhasil disimpan.');
    }

    public function storeHighlight(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tipe' => ['required', 'in:keunggulan,statistik'],
            'judul' => ['required', 'string', 'max:150'],
            'nilai' => ['nullable', 'string', 'max:80'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'ikon' => ['required', 'string', 'max:40'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['urutan'] = $data['urutan'] ?? ((SchoolHighlight::where('tipe', $data['tipe'])->max('urutan') ?? 0) + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        SchoolHighlight::create($data);

        return back()->with('success', 'Item '.ucfirst($data['tipe']).' berhasil ditambahkan.');
    }

    public function updateHighlight(Request $request, SchoolHighlight $highlight): RedirectResponse
    {
        $data = $request->validate([
            'tipe' => ['required', 'in:keunggulan,statistik'],
            'judul' => ['required', 'string', 'max:150'],
            'nilai' => ['nullable', 'string', 'max:80'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'ikon' => ['required', 'string', 'max:40'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $highlight->update($data);

        return back()->with('success', 'Item berhasil diperbarui.');
    }

    public function destroyHighlight(SchoolHighlight $highlight): RedirectResponse
    {
        $highlight->delete();

        return back()->with('success', 'Item berhasil dihapus.');
    }
}
