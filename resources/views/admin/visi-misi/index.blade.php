@extends('layouts.admin')

@section('title', 'Kelola Visi & Misi')
@section('header', 'Manajemen Visi & Misi Sekolah')
@section('subheader', 'Tambah, ubah, atur urutan, atau sembunyikan poin Visi & Misi sekolah tanpa coding')

@section('content')
    <!-- Visi Utama -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900">Visi Utama Sekolah</h2>
        <form action="{{ route('admin.visi-misi.utama') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pernyataan Visi Utama *</label>
                <textarea name="visi_utama" rows="3" required
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">{{ old('visi_utama', $setting->visi_utama) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Penjelasan Tambahan</label>
                <input type="text" name="visi_keterangan" value="{{ old('visi_keterangan', $setting->visi_keterangan) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold transition">
                Simpan Visi Utama
            </button>
        </form>
    </div>

    <!-- Form Tambah Poin Visi / Misi -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900">+ Tambah Poin Visi atau Misi Baru</h2>
        <form action="{{ route('admin.visi-misi.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis *</label>
                <select name="jenis" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                    <option value="misi">Misi Sekolah</option>
                    <option value="visi">Pilar Visi</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Singkat (Opsional)</label>
                <input type="text" name="judul" placeholder="Contoh: Pembelajaran Aktif"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Visi / Misi *</label>
                <input type="text" name="isi" required placeholder="Tuliskan poin visi atau misi di sini..."
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                    + Tambah
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Pilar Visi & Poin Misi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach(['visi' => ['title' => 'Pilar Visi Tambahan', 'items' => $visiItems], 'misi' => ['title' => 'Daftar Misi Sekolah', 'items' => $misiItems]] as $jenis => $group)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900">{{ $group['title'] }}</h3>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                        {{ $group['items']->count() }} item
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($group['items'] as $item)
                        <div class="rounded-xl border border-slate-200 p-4 space-y-3 bg-slate-50/70">
                            <form action="{{ route('admin.visi-misi.update', $item) }}" method="POST" class="space-y-2.5">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                    <div class="sm:col-span-3">
                                        <select name="jenis" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                            <option value="visi" @selected($item->jenis === 'visi')>Visi</option>
                                            <option value="misi" @selected($item->jenis === 'misi')>Misi</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-7">
                                        <input type="text" name="judul" value="{{ $item->judul }}" placeholder="Judul singkat"
                                               class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white font-semibold">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <input type="number" name="urutan" value="{{ $item->urutan }}" min="0" title="Urutan tampil"
                                               class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    </div>
                                </div>
                                <textarea name="isi" rows="2" required
                                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">{{ $item->isi }}</textarea>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-700">
                                        <input type="checkbox" name="is_active" value="1" @checked($item->is_active) class="rounded border-slate-300">
                                        <span>Tampilkan di website</span>
                                    </label>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>

                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-200/70">
                                <form action="{{ route('admin.visi-misi.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-500">Belum ada data pada bagian ini.</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection
