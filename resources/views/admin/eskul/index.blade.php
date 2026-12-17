@extends('layouts.admin')

@section('title', 'Kelola Eskul Sekolah')
@section('header', 'Manajemen Ekstrakurikuler Sekolah')
@section('subheader', 'Tambah, ubah, unggah foto, dan kelola jadwal ekstrakurikuler sekolah')

@section('content')
    <!-- Tambah Eskul Baru -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900">+ Tambah Ekstrakurikuler Baru</h2>
        <form action="{{ route('admin.eskul.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            @csrf
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Ekstrakurikuler *</label>
                <input type="text" name="nama" required placeholder="Contoh: Bola Voli / Tahfidz"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <input type="text" name="kategori" required value="Umum" placeholder="Olahraga / Keagamaan / Seni"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pembina</label>
                <input type="text" name="pembina" placeholder="Nama pembina eskul"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Urutan</label>
                <input type="number" name="urutan" min="0" placeholder="Auto"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jadwal Latihan</label>
                <input type="text" name="jadwal" placeholder="Setiap Sabtu, 08.00 - 10.00 WIB"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Kegiatan</label>
                <input type="text" name="lokasi" placeholder="Lapangan Sekolah / Mushola"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Eskul (Opsional)</label>
                <input type="file" name="foto" accept="image/*"
                       class="block w-full text-xs text-slate-600 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold">
            </div>
            <div class="md:col-span-12">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Ekstrakurikuler *</label>
                <textarea name="deskripsi" rows="2" required placeholder="Jelaskan kegiatan dan tujuan ekstrakurikuler..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
            </div>
            <div class="md:col-span-12 flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                    <span>Langsung tampilkan di website</span>
                </label>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                    + Simpan Ekstrakurikuler
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Eskul -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($eskuls as $eskul)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="relative h-44 bg-slate-200">
                    @if($eskul->foto_url)
                        <img src="{{ $eskul->foto_url }}" alt="{{ $eskul->nama }}" class="w-full h-full object-cover">
                    @endif
                    <div class="absolute top-3 left-3 flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-white/95 text-slate-900 text-xs font-bold">{{ $eskul->kategori }}</span>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $eskul->is_active ? 'bg-emerald-500 text-white' : 'bg-slate-700 text-white' }}">
                            {{ $eskul->is_active ? 'Tampil' : 'Disembunyikan' }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('admin.eskul.update', $eskul) }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Nama Eskul</label>
                            <input type="text" name="nama" value="{{ $eskul->nama }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Kategori</label>
                            <input type="text" name="kategori" value="{{ $eskul->kategori }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Pembina</label>
                            <input type="text" name="pembina" value="{{ $eskul->pembina }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Jadwal</label>
                            <input type="text" name="jadwal" value="{{ $eskul->jadwal }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Lokasi</label>
                            <input type="text" name="lokasi" value="{{ $eskul->lokasi }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Urutan</label>
                            <input type="number" name="urutan" value="{{ $eskul->urutan }}" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">{{ $eskul->deskripsi }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100">
                        <label class="inline-flex items-center gap-1.5 text-xs text-slate-700">
                            <input type="checkbox" name="is_active" value="1" @checked($eskul->is_active)>
                            <span>Tampilkan di website</span>
                        </label>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <form action="{{ route('admin.eskul.destroy', $eskul) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus eskul {{ $eskul->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus Eskul</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada ekstrakurikuler yang ditambahkan.
            </div>
        @endforelse
    </div>
@endsection
