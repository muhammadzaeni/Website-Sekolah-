@extends('layouts.admin')

@section('title', 'Identitas, Logo & Hero')
@section('header', 'Identitas, Logo & Gambar Hero Sekolah')
@section('subheader', 'Ubah nama sekolah, alamat, kontak, logo, dan gambar latar utama website')

@section('content')
    <form action="{{ route('admin.sekolah.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Identitas & Kontak -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Utama Sekolah</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sekolah *</label>
                        <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $setting->nama_sekolah) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Singkat</label>
                        <input type="text" name="nama_singkat" value="{{ old('nama_singkat', $setting->nama_singkat) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Yayasan</label>
                    <input type="text" name="nama_yayasan" value="{{ old('nama_yayasan', $setting->nama_yayasan) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tagline / Motto Sekolah</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat di Halaman Depan (Hero)</label>
                    <textarea name="hero_deskripsi" rows="3"
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">{{ old('hero_deskripsi', $setting->hero_deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NPSN</label>
                        <input type="text" name="npsn" value="{{ old('npsn', $setting->npsn) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Akreditasi</label>
                        <input type="text" name="akreditasi" value="{{ old('akreditasi', $setting->akreditasi) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2"
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">{{ old('alamat', $setting->alamat) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $setting->telepon) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Operasional</label>
                        <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $setting->jam_operasional) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Link Portal Raport (Menu Raport di Navbar)</label>
                    <input type="text" name="raport_url" value="{{ old('raport_url', $setting->effective_raport_url) }}"
                           placeholder="https://raport.smasmanbaulhuda.sch.id atau http://127.0.0.1:8001"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
                    <p class="mt-1 text-[11px] text-slate-500">Default lokal: <code>http://127.0.0.1:8001</code> (otomatis terhubung ke project <code>erapor-sma</code>). Jika sudah online, ganti dengan domain e-Rapor.</p>
                </div>
            </div>

            <!-- Logo & Gambar Hero -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900">Logo Sekolah</h2>
                    <div class="flex items-center gap-4">
                        @if($setting->logo_url)
                            <img src="{{ $setting->logo_url }}" alt="Logo Sekolah" class="w-20 h-20 rounded-2xl object-cover border border-slate-200 bg-white p-1">
                        @endif
                        <div class="flex-1 space-y-2">
                            <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold hover:file:bg-sky-100">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                                <input type="checkbox" name="reset_logo" value="1" class="rounded border-slate-300">
                                <span>Kembalikan ke logo default (Raport)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900">Gambar Latar / Hero Sekolah</h2>
                    @if($setting->hero_image_url)
                        <img src="{{ $setting->hero_image_url }}" alt="Gambar Sekolah" class="w-full h-44 rounded-2xl object-cover border border-slate-200">
                    @endif
                    <input type="file" name="hero_image" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold hover:file:bg-sky-100">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="reset_hero" value="1" class="rounded border-slate-300">
                        <span>Kembalikan ke gambar halaman sekolah default (Raport)</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3 px-6 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm shadow-lg shadow-sky-600/20 transition">
                    Simpan Pengaturan Sekolah
                </button>
            </div>
        </div>
    </form>
@endsection
