@extends('layouts.public')

@section('title', $activity->judul . ' — ' . $setting->nama_sekolah)

@section('content')
    <article class="pt-28 pb-20 bg-slate-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <!-- Breadcrumb & Back -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('home') }}#kegiatan-sekolah"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Kembali ke Kegiatan Sekolah</span>
                </a>
                <span class="px-3.5 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold">
                    {{ $activity->kategori }}
                </span>
            </div>

            <!-- Header & Cover -->
            <header class="space-y-5">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $activity->judul }}
                </h1>
                <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-500 font-medium">
                    <span>{{ $activity->tanggal?->translatedFormat('d F Y') }}</span>
                    @if($activity->lokasi)
                        <span>&bull;</span>
                        <span>{{ $activity->lokasi }}</span>
                    @endif
                </div>

                @if($activity->foto_utama_url)
                    <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 bg-slate-200 aspect-[16/9]">
                        <img src="{{ $activity->foto_utama_url }}"
                             alt="{{ $activity->judul }}"
                             class="w-full h-full object-cover cursor-zoom-in"
                             onclick="openLightbox(0)">
                    </div>
                @endif
            </header>

            <!-- Deskripsi Kegiatan -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-7 sm:p-10 shadow-xs space-y-5">
                @if($activity->ringkasan)
                    <p class="text-base sm:text-lg font-semibold text-slate-800 leading-relaxed border-l-4 border-sky-500 pl-4">
                        {{ $activity->ringkasan }}
                    </p>
                @endif
                <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                    {{ $activity->deskripsi }}
                </div>
            </div>

            <!-- Galeri Foto Kegiatan -->
            @php($gallery = collect())
            @if($activity->foto_utama_url)
                @php($gallery->push(['url' => $activity->foto_utama_url, 'caption' => $activity->judul]))
            @endif
            @foreach($activity->photos as $photo)
                @if($photo->foto_url)
                    @php($gallery->push(['url' => $photo->foto_url, 'caption' => $photo->caption ?: $activity->judul]))
                @endif
            @endforeach

            @if($activity->photos->isNotEmpty())
                <section class="space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-extrabold text-slate-900">Galeri Foto Dokumentasi</h2>
                        <span class="text-xs font-semibold text-slate-500">{{ $activity->photos->count() }} Foto Tambahan</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($activity->photos as $idx => $photo)
                            @php($lightboxIdx = ($activity->foto_utama_url ? 1 : 0) + $idx)
                            <div class="group rounded-2xl overflow-hidden bg-white border border-slate-200 shadow-xs cursor-zoom-in card-lift"
                                 onclick="openLightbox({{ $lightboxIdx }})">
                                <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
                                    <img src="{{ $photo->foto_url }}"
                                         alt="{{ $photo->caption ?: $activity->judul }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                </div>
                                @if($photo->caption)
                                    <div class="px-4 py-3 text-xs text-slate-600 font-medium">
                                        {{ $photo->caption }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Kegiatan Lainnya -->
            @if($otherActivities->isNotEmpty())
                <section class="pt-8 border-t border-slate-200 space-y-6">
                    <h2 class="text-2xl font-extrabold text-slate-900">Kegiatan Sekolah Lainnya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($otherActivities as $other)
                            <a href="{{ route('kegiatan.show', $other->slug) }}"
                               class="card-lift group bg-white rounded-2xl border border-slate-200 overflow-hidden block">
                                <div class="aspect-[16/10] bg-slate-200 overflow-hidden">
                                    @if($other->foto_utama_url)
                                        <img src="{{ $other->foto_utama_url }}" alt="{{ $other->judul }}"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @endif
                                </div>
                                <div class="p-4 space-y-1.5">
                                    <div class="text-[11px] font-semibold text-sky-700">{{ $other->tanggal?->translatedFormat('d M Y') }}</div>
                                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-sky-700 transition line-clamp-2">{{ $other->judul }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>

    <!-- Lightbox Galeri Foto -->
    <div id="photo-lightbox"
         class="modal-shell fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4"
         onclick="if(event.target === this) closeLightbox()">
        <button type="button" onclick="closeLightbox()" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl flex items-center justify-center transition">&times;</button>
        <button type="button" onclick="stepLightbox(-1)" class="absolute left-4 sm:left-8 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">&lsaquo;</button>
        <div class="modal-panel max-w-4xl w-full text-center space-y-3">
            <img id="lightbox-img" src="" alt="" class="max-h-[80vh] mx-auto rounded-2xl shadow-2xl object-contain">
            <p id="lightbox-caption" class="text-sm text-slate-200"></p>
        </div>
        <button type="button" onclick="stepLightbox(1)" class="absolute right-4 sm:right-8 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">&rsaquo;</button>
    </div>
@endsection

@push('scripts')
<script>
    const galleryItems = @json($gallery->values());
    let currentLightboxIndex = 0;

    function renderLightbox() {
        const item = galleryItems[currentLightboxIndex];
        if (!item) return;
        document.getElementById('lightbox-img').src = item.url;
        document.getElementById('lightbox-caption').textContent = item.caption || '';
    }

    function openLightbox(index) {
        if (!galleryItems.length) return;
        currentLightboxIndex = Math.max(0, Math.min(index, galleryItems.length - 1));
        renderLightbox();
        document.getElementById('photo-lightbox')?.classList.add('is-open');
    }

    function closeLightbox() {
        document.getElementById('photo-lightbox')?.classList.remove('is-open');
    }

    function stepLightbox(delta) {
        if (!galleryItems.length) return;
        currentLightboxIndex = (currentLightboxIndex + delta + galleryItems.length) % galleryItems.length;
        renderLightbox();
    }

    document.addEventListener('keydown', (e) => {
        const box = document.getElementById('photo-lightbox');
        if (!box || !box.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') stepLightbox(-1);
        if (e.key === 'ArrowRight') stepLightbox(1);
    });
</script>
@endpush
