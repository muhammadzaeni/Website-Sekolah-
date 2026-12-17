@extends('layouts.admin')

@section('title', 'Kelola Tentang Sekolah')
@section('header', 'Manajemen Tentang Sekolah')
@section('subheader', 'Atur profil sekolah, sambutan kepala sekolah, statistik singkat, dan kartu keunggulan')

@section('content')
    <!-- Profil & Sambutan Kepala Sekolah -->
    <form action="{{ route('admin.tentang.update') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Profil &amp; Sambutan Kepala Sekolah</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Bagian Tentang Sekolah *</label>
                <input type="text" name="tentang_judul" value="{{ old('tentang_judul', $setting->tentang_judul) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Label / Subjudul</label>
                <input type="text" name="tentang_subjudul" value="{{ old('tentang_subjudul', $setting->tentang_subjudul) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Lengkap Tentang Sekolah *</label>
            <textarea name="tentang_deskripsi" rows="5" required
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('tentang_deskripsi', $setting->tentang_deskripsi) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Sejarah / Latar Belakang Singkat</label>
            <textarea name="sejarah_singkat" rows="3"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('sejarah_singkat', $setting->sejarah_singkat) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kepala Sekolah</label>
                <input type="text" name="kepsek_nama" value="{{ old('kepsek_nama', $setting->kepsek_nama) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan</label>
                <input type="text" name="kepsek_jabatan" value="{{ old('kepsek_jabatan', $setting->kepsek_jabatan) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Kepala Sekolah (Opsional)</label>
                <input type="file" name="kepsek_foto" accept="image/*"
                       class="block w-full text-xs text-slate-600 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold">
                @if($setting->kepsek_foto_url)
                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 mt-1 cursor-pointer">
                        <input type="checkbox" name="hapus_kepsek_foto" value="1">
                        <span>Hapus foto kepala sekolah</span>
                    </label>
                @endif
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Sambutan Kepala Sekolah</label>
            <textarea name="kepsek_sambutan" rows="3"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('kepsek_sambutan', $setting->kepsek_sambutan) }}</textarea>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold transition">
            Simpan Profil Tentang Sekolah
        </button>
    </form>

    <!-- Tambah Kartu Keunggulan / Statistik -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900">+ Tambah Kartu Keunggulan atau Statistik Hero</h2>
        <form action="{{ route('admin.tentang.highlights.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe *</label>
                <select name="tipe" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                    <option value="keunggulan">Kartu Keunggulan</option>
                    <option value="statistik">Statistik Hero (3 Kotak)</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul *</label>
                <input type="text" name="judul" required placeholder="Contoh: Tenaga Pendidik"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai (Jika Statistik)</label>
                <input type="text" name="nilai" placeholder="Contoh: 25+ / Merdeka"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <input type="text" name="deskripsi" placeholder="Penjelasan singkat..."
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ikon</label>
                <select name="ikon" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                    <option value="sparkles">Bintang</option>
                    <option value="academic">Toga / Akademik</option>
                    <option value="book">Buku</option>
                    <option value="heart">Karakter / Hati</option>
                    <option value="trophy">Piala / Prestasi</option>
                    <option value="users">Siswa / Guru</option>
                    <option value="building">Gedung</option>
                    <option value="shield">Perisai</option>
                </select>
            </div>
            <div class="md:col-span-12">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                    + Tambahkan Kartu
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Kartu Keunggulan & Statistik -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach(['keunggulan' => ['title' => 'Kartu Keunggulan Sekolah', 'items' => $keunggulanItems], 'statistik' => ['title' => 'Statistik Singkat Hero', 'items' => $statistikItems]] as $group)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <h3 class="text-base font-bold text-slate-900">{{ $group['title'] }}</h3>
                <div class="space-y-3">
                    @forelse($group['items'] as $item)
                        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50/70 space-y-3">
                            <form action="{{ route('admin.tentang.highlights.update', $item) }}" method="POST" class="space-y-2.5">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                    <input type="hidden" name="tipe" value="{{ $item->tipe }}">
                                    <div class="sm:col-span-5">
                                        <input type="text" name="judul" value="{{ $item->judul }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white font-semibold">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <input type="text" name="nilai" value="{{ $item->nilai }}" placeholder="Nilai" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <select name="ikon" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                            @foreach(['sparkles','academic','book','heart','trophy','users','building','shield'] as $icon)
                                                <option value="{{ $icon }}" @selected($item->ikon === $icon)>{{ ucfirst($icon) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <input type="number" name="urutan" value="{{ $item->urutan }}" min="0" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                    </div>
                                </div>
                                <textarea name="deskripsi" rows="2" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">{{ $item->deskripsi }}</textarea>
                                <div class="flex items-center justify-between">
                                    <label class="inline-flex items-center gap-1.5 text-xs">
                                        <input type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                                        <span>Aktif</span>
                                    </label>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                            <form action="{{ route('admin.tentang.highlights.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Hapus item ini?')" class="text-right">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <div class="text-xs text-slate-500 text-center py-4">Belum ada data.</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection
