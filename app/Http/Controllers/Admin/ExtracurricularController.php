<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExtracurricularController extends Controller
{
    public function index(): View
    {
        $eskuls = Extracurricular::ordered()->get();

        return view('admin.eskul.index', compact('eskuls'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'pembina' => ['nullable', 'string', 'max:150'],
            'jadwal' => ['nullable', 'string', 'max:150'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            'foto' => ['nullable', 'image', 'max:5120'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['nama']);
        $data['urutan'] = $data['urutan'] ?? ((Extracurricular::max('urutan') ?? 0) + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('foto')) {
            $data['foto_path'] = MediaHelper::storeImage($request->file('foto'), 'eskul');
        }

        unset($data['foto']);
        Extracurricular::create($data);

        return back()->with('success', 'Ekstrakurikuler baru berhasil ditambahkan.');
    }

    public function update(Request $request, Extracurricular $extracurricular): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'pembina' => ['nullable', 'string', 'max:150'],
            'jadwal' => ['nullable', 'string', 'max:150'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            'foto' => ['nullable', 'image', 'max:5120'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($extracurricular->nama !== $data['nama']) {
            $data['slug'] = $this->uniqueSlug($data['nama'], $extracurricular->id);
        }

        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            MediaHelper::deleteUploaded($extracurricular->foto_path);
            $data['foto_path'] = MediaHelper::storeImage($request->file('foto'), 'eskul');
        }

        unset($data['foto']);
        $extracurricular->update($data);

        return back()->with('success', 'Data ekstrakurikuler berhasil diperbarui.');
    }

    public function toggle(Extracurricular $extracurricular): RedirectResponse
    {
        $extracurricular->update(['is_active' => ! $extracurricular->is_active]);

        return back()->with('success', 'Status ekstrakurikuler berhasil diubah.');
    }

    public function destroy(Extracurricular $extracurricular): RedirectResponse
    {
        MediaHelper::deleteUploaded($extracurricular->foto_path);
        $extracurricular->delete();

        return back()->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }

    private function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'eskul';
        $slug = $base;
        $counter = 2;

        while (Extracurricular::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
