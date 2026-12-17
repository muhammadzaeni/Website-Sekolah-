@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru')
@section('header', $isEdit ? 'Edit Kegiatan & Kelola Foto' : 'Tambah Kegiatan Sekolah Baru')
@section('subheader', 'Lengkapi detail kegiatan dan unggah foto utama serta galeri dokumentasi')

@section('content')
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.kegiatan.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke Daftar Kegiatan
        </a>
        @if($isEdit && $activity->is_published)
            <a href="{{ route('kegiatan.show', $activity->slug) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-50 border border-sky-200 text-xs font-bold text-sky-700 hover:bg-sky-100">
                Lihat Halaman Kegiatan &#8599;
            </a>
        @endif
    </div>

    <form action="{{ $isEdit ? route('admin.kegiatan.update', $activity) : route('admin.kegiatan.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Kegiatan *</label>
                <input type="text" name="judul" value="{{ old('judul', $activity->judul) }}" required
                       placeholder="Contoh: Peringatan Hari Santri Nasional"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $activity->kategori ?: 'Kesiswaan') }}" required
                           placeholder="Kesiswaan / Keagamaan / Akademik"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Kegiatan *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', optional($activity->tanggal)->format('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $activity->lokasi) }}"
                           placeholder="Aula / Lapangan Sekolah"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Singkat</label>
                <textarea name="ringkasan" rows="2" placeholder="Ringkasan singkat yang tampil di kartu kegiatan..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('ringkasan', $activity->ringkasan) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Lengkap Kegiatan *</label>
                <textarea name="deskripsi" rows="8" required placeholder="Tuliskan cerita atau laporan lengkap kegiatan..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('deskripsi', $activity->deskripsi) }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <h2 class="text-sm font-bold text-slate-900">Foto Utama (Cover)</h2>
                @if($isEdit && $activity->foto_utama_url)
                    <img src="{{ $activity->foto_utama_url }}" alt="" class="w-full h-40 rounded-xl object-cover border border-slate-200">
                @endif
                <input type="file" name="foto_utama" accept="image/*"
                       class="block w-full text-xs text-slate-600 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold">
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <h2 class="text-sm font-bold text-slate-900">Tambah Foto Galeri Dokumentasi</h2>
                <p class="text-xs text-slate-500">Anda bisa memilih banyak foto sekaligus (maksimal 20 foto per unggah).</p>
                <input type="file" name="galeri_fotos[]" accept="image/*" multiple
                       class="block w-full text-xs text-slate-600 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold">
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $activity->is_published)) class="rounded border-slate-300">
                    <span class="font-medium">Tayangkan di website publik</span>
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $activity->is_featured)) class="rounded border-slate-300">
                    <span class="font-medium">Tandai sebagai Kegiatan Sorotan</span>
                </label>

                <button type="submit"
                        class="w-full mt-2 py-3 px-5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold shadow-md transition">
                    {{ $isEdit ? 'Simpan Perubahan Kegiatan' : 'Simpan Kegiatan Baru' }}
                </button>
            </div>
        </div>
    </form>

    @if($isEdit)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Galeri Foto Kegiatan ({{ $activity->photos->count() }} Foto)</h2>
            </div>

            @if($activity->photos->isEmpty())
                <div class="py-8 text-center text-xs text-slate-500">
                    Belum ada foto galeri tambahan. Gunakan form "Tambah Foto Galeri Dokumentasi" di atas lalu klik Simpan.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($activity->photos as $photo)
                        <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col">
                            <img src="{{ $photo->foto_url }}" alt="" class="w-full h-36 object-cover bg-slate-200">
                            <div class="p-3 space-y-2 flex-1 flex flex-col justify-between">
                                <form action="{{ route('admin.kegiatan.photo.update', $photo) }}" method="POST" class="space-y-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="caption" value="{{ $photo->caption }}" placeholder="Keterangan foto (opsional)"
                                           class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    <button type="submit" class="w-full py-1 rounded-lg bg-slate-800 text-white text-[11px] font-semibold">
                                        Simpan Keterangan
                                    </button>
                                </form>

                                <form action="{{ route('admin.kegiatan.photo.destroy', $photo) }}" method="POST"
                                      onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-semibold">
                                        Hapus Foto
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
@endsection
