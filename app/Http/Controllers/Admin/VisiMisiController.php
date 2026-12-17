<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use App\Models\VisiMisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisiMisiController extends Controller
{
    public function index(): View
    {
        $setting = SchoolSetting::current();
        $items = VisiMisi::orderBy('jenis')->orderBy('urutan')->orderBy('id')->get();
        $visiItems = $items->where('jenis', 'visi')->values();
        $misiItems = $items->where('jenis', 'misi')->values();

        return view('admin.visi-misi.index', compact('setting', 'visiItems', 'misiItems'));
    }

    public function updateUtama(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'visi_utama' => ['required', 'string', 'max:3000'],
            'visi_keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $setting = SchoolSetting::firstOrCreate([]);
        $setting->update($data);

        return back()->with('success', 'Visi utama sekolah berhasil diperbarui.');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:visi,misi'],
            'judul' => ['nullable', 'string', 'max:180'],
            'isi' => ['required', 'string', 'max:2000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['urutan'] = $data['urutan'] ?? ((VisiMisi::where('jenis', $data['jenis'])->max('urutan') ?? 0) + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        VisiMisi::create($data);

        return back()->with('success', ucfirst($data['jenis']).' baru berhasil ditambahkan.');
    }

    public function update(Request $request, VisiMisi $visiMisi): RedirectResponse
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:visi,misi'],
            'judul' => ['nullable', 'string', 'max:180'],
            'isi' => ['required', 'string', 'max:2000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $visiMisi->update($data);

        return back()->with('success', 'Data '.ucfirst($visiMisi->jenis).' berhasil diperbarui.');
    }

    public function toggle(VisiMisi $visiMisi): RedirectResponse
    {
        $visiMisi->update(['is_active' => ! $visiMisi->is_active]);

        return back()->with('success', 'Status tampilan berhasil diubah.');
    }

    public function destroy(VisiMisi $visiMisi): RedirectResponse
    {
        $visiMisi->delete();

        return back()->with('success', 'Item Visi/Misi berhasil dihapus.');
    }
}
