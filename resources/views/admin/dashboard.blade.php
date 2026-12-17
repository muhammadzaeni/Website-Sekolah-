@extends('layouts.admin')

@section('title', 'Dashboard Back Office')
@section('header', 'Dashboard Back Office')
@section('subheader', 'Kelola seluruh konten website ' . $setting->nama_sekolah . ' secara mandiri tanpa coding')

@section('content')
    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.visi-misi.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-sky-300 hover:shadow-md transition">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Visi &amp; Misi</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['visi_count'] + $stats['misi_count'] }}</div>
            <div class="mt-1 text-xs text-sky-700 font-medium">{{ $stats['visi_count'] }} pilar visi &bull; {{ $stats['misi_count'] }} poin misi</div>
        </a>

        <a href="{{ route('admin.tentang.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-sky-300 hover:shadow-md transition">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tentang Sekolah</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['highlight_count'] }}</div>
            <div class="mt-1 text-xs text-sky-700 font-medium">Kartu keunggulan &amp; statistik</div>
        </a>

        <a href="{{ route('admin.eskul.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-sky-300 hover:shadow-md transition">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Eskul Sekolah</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['eskul_count'] }}</div>
            <div class="mt-1 text-xs text-emerald-700 font-medium">{{ $stats['eskul_active'] }} eskul aktif tampil</div>
        </a>

        <a href="{{ route('admin.kegiatan.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-sky-300 hover:shadow-md transition">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kegiatan &amp; Foto</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['kegiatan_count'] }}</div>
            <div class="mt-1 text-xs text-indigo-700 font-medium">{{ $stats['kegiatan_published'] }} terbit &bull; {{ $stats['foto_count'] }} foto galeri</div>
        </a>
    </div>

    <!-- Aksi Cepat -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900">Menu Pengelolaan Cepat</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <a href="{{ route('admin.kegiatan.create') }}" class="p-4 rounded-xl bg-sky-50 border border-sky-200 hover:bg-sky-100 transition">
                    <div class="font-bold text-sky-900">+ Tambah Kegiatan</div>
                    <div class="text-xs text-sky-700 mt-0.5">Unggah berita &amp; foto kegiatan</div>
                </a>
                <a href="{{ route('admin.eskul.index') }}" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 transition">
                    <div class="font-bold text-emerald-900">Kelola Eskul</div>
                    <div class="text-xs text-emerald-700 mt-0.5">Tambah eskul, jadwal &amp; foto</div>
                </a>
                <a href="{{ route('admin.visi-misi.index') }}" class="p-4 rounded-xl bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 transition">
                    <div class="font-bold text-indigo-900">Edit Visi &amp; Misi</div>
                    <div class="text-xs text-indigo-700 mt-0.5">Tambah / ubah poin visi misi</div>
                </a>
                <a href="{{ route('admin.sekolah.edit') }}" class="p-4 rounded-xl bg-amber-50 border border-amber-200 hover:bg-amber-100 transition">
                    <div class="font-bold text-amber-900">Logo &amp; Tampilan</div>
                    <div class="text-xs text-amber-700 mt-0.5">Ubah nama, logo &amp; foto utama</div>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Kegiatan Terbaru</h2>
                <a href="{{ route('admin.kegiatan.index') }}" class="text-xs font-semibold text-sky-700 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($recentActivities as $act)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($act->foto_utama_url)
                                <img src="{{ $act->foto_utama_url }}" alt="" class="w-12 h-12 rounded-xl object-cover shrink-0 bg-slate-100">
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate">{{ $act->judul }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $act->tanggal?->format('d/m/Y') }} &bull; {{ $act->kategori }} &bull; {{ $act->photos_count }} foto galeri
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.kegiatan.edit', $act) }}"
                           class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 shrink-0">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="py-6 text-center text-sm text-slate-500">Belum ada data kegiatan.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
