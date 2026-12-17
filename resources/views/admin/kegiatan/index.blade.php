@extends('layouts.admin')

@section('title', 'Kelola Kegiatan Sekolah')
@section('header', 'Manajemen Kegiatan & Foto Sekolah')
@section('subheader', 'Tambah kegiatan baru, unggah foto utama dan banyak foto dokumentasi galeri')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.kegiatan.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul kegiatan..."
                   class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm w-56">
            <select name="kategori" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold">Cari</button>
        </form>

        <a href="{{ route('admin.kegiatan.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition">
            <span>+ Tambah Kegiatan Baru</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($activities as $act)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col shadow-xs">
                <div class="relative h-44 bg-slate-200">
                    @if($act->foto_utama_url)
                        <img src="{{ $act->foto_utama_url }}" alt="{{ $act->judul }}" class="w-full h-full object-cover">
                    @endif
                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded-full bg-white/95 text-slate-900 text-[11px] font-bold">{{ $act->kategori }}</span>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $act->is_published ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-slate-950' }}">
                            {{ $act->is_published ? 'Tayang' : 'Draft' }}
                        </span>
                    </div>
                    <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-slate-950/75 text-white text-[11px] font-semibold">
                        {{ $act->photos_count }} Foto Galeri
                    </span>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-1.5">
                        <div class="text-xs text-slate-500 font-medium">
                            {{ $act->tanggal?->translatedFormat('d F Y') }}
                            @if($act->lokasi) &bull; {{ $act->lokasi }} @endif
                        </div>
                        <h3 class="text-base font-bold text-slate-900 line-clamp-2">{{ $act->judul }}</h3>
                        <p class="text-xs text-slate-600 line-clamp-2">{{ $act->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($act->deskripsi), 100) }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('admin.kegiatan.edit', $act) }}"
                           class="px-3.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
                            Edit &amp; Kelola Foto
                        </a>
                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.kegiatan.toggle', $act) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    {{ $act->is_published ? 'Sembunyikan' : 'Tayangkan' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.kegiatan.destroy', $act) }}" method="POST"
                                  onsubmit="return confirm('Hapus kegiatan ini beserta seluruh fotonya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200 p-12 text-center text-sm text-slate-500">
                Belum ada kegiatan yang sesuai filter.
            </div>
        @endforelse
    </div>

    <div>
        {{ $activities->links() }}
    </div>
@endsection
