@extends('layouts.public')

@section('title', $setting->nama_sekolah . ' — Profil Resmi Sekolah')

@section('content')
    <!-- HERO SECTION (Gambar & Logo Sama Seperti Halaman Login Raport) -->
    <section id="beranda" class="relative min-h-[92vh] flex items-center overflow-hidden bg-slate-950 text-white pt-24 pb-20">
        @if($setting->hero_image_url)
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <img src="{{ $setting->hero_image_url }}"
                     alt="{{ $setting->nama_sekolah }}"
                     class="w-full h-full object-cover object-center hero-bg-motion opacity-85">
            </div>
        @endif

        <!-- Refined Multi-layer Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950/85 via-slate-900/65 to-sky-950/80 pointer-events-none"></div>
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-slate-50 to-transparent pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Kolom Kiri: Identitas Utama -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold tracking-wide text-sky-200 hero-stagger-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ $setting->nama_yayasan ?? 'Yayasan Pendidikan Islam Manbaul Huda Serena' }}</span>
                    </div>

                    <div class="space-y-4 hero-stagger-2">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.08] drop-shadow-sm">
                            {{ $setting->nama_sekolah }}
                        </h1>
                        @if($setting->tagline)
                            <p class="font-serif italic text-2xl sm:text-3xl text-sky-200/95 leading-snug">
                                "{{ $setting->tagline }}"
                            </p>
                        @endif
                        @if($setting->hero_deskripsi)
                            <p class="text-sm sm:text-base text-slate-200/90 max-w-2xl leading-relaxed">
                                {{ $setting->hero_deskripsi }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2 hero-stagger-3">
                        <a href="#tentang-sekolah"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-sky-500 hover:bg-sky-400 text-white text-sm font-bold shadow-lg shadow-sky-500/30 transition-all duration-300 hover:-translate-y-0.5">
                            <span>Jelajahi Profil Sekolah</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <a href="#kegiatan-sekolah"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/25 text-white text-sm font-semibold transition-all duration-300 hover:-translate-y-0.5">
                            <span>Lihat Kegiatan Sekolah</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Kartu Identitas Glassmorphic -->
                <div class="lg:col-span-5 hero-stagger-4">
                    <div class="bg-slate-900/50 backdrop-blur-xl border border-white/20 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
                        <div class="flex items-center gap-4">
                            @if($setting->logo_url)
                                <img src="{{ $setting->logo_url }}"
                                     alt="Logo {{ $setting->nama_sekolah }}"
                                     class="w-16 h-16 rounded-2xl object-cover bg-white p-1 shadow-lg ring-2 ring-white/30 shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-sky-500 flex items-center justify-center font-extrabold text-xl text-white shrink-0">
                                    MH
                                </div>
                            @endif
                            <div>
                                <div class="text-xs uppercase tracking-widest text-sky-300 font-semibold">Profil Resmi</div>
                                <div class="text-lg font-bold text-white leading-tight">{{ $setting->nama_sekolah }}</div>
                                @if($setting->akreditasi)
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-[11px] font-semibold">
                                        {{ $setting->akreditasi }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 text-xs sm:text-sm text-slate-200 border-t border-white/15 pt-5">
                            @if($setting->alamat)
                                <div class="flex items-start gap-3">
                                    <svg class="w-4 h-4 text-sky-300 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="leading-relaxed">{{ $setting->alamat }}</span>
                                </div>
                            @endif
                            @if($setting->email)
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-sky-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $setting->email }}</span>
                                </div>
                            @endif
                            @if($setting->jam_operasional)
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-sky-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $setting->jam_operasional }}</span>
                                </div>
                            @endif
                        </div>

                        @if($statistikItems->isNotEmpty())
                            <div class="grid grid-cols-3 gap-2.5 pt-2">
                                @foreach($statistikItems->take(3) as $stat)
                                    <div class="rounded-2xl bg-white/10 border border-white/15 px-3 py-3 text-center">
                                        <div class="text-sm sm:text-base font-extrabold text-sky-200">{{ $stat->nilai ?: '-' }}</div>
                                        <div class="text-[11px] text-slate-300 mt-0.5 leading-tight">{{ $stat->judul }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 1. SEKOLAH VISI MISI -->
    <section id="visi-misi" class="py-20 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            <div class="max-w-2xl reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase tracking-wider">
                    Arah &amp; Tujuan Pendidikan
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Visi &amp; Misi Sekolah
                </h2>
                <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                    Komitmen {{ $setting->nama_sekolah }} dalam membentuk insan berkarakter, berilmu, dan siap menghadapi masa depan.
                </p>
            </div>

            <!-- Visi Utama Card -->
            <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-sky-950 text-white p-8 sm:p-12 shadow-xl">
                <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-sky-500/20 blur-3xl pointer-events-none"></div>
                <div class="relative z-10 max-w-4xl space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-sky-200 uppercase tracking-wider">
                        Visi Sekolah
                    </div>
                    <blockquote class="font-serif italic text-2xl sm:text-3xl lg:text-4xl leading-snug text-white">
                        "{{ $setting->visi_utama }}"
                    </blockquote>
                    @if($setting->visi_keterangan)
                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-3xl">
                            {{ $setting->visi_keterangan }}
                        </p>
                    @endif

                    @if($visiItems->isNotEmpty())
                        <div class="pt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($visiItems as $visi)
                                <div class="rounded-2xl bg-white/10 border border-white/15 p-5 backdrop-blur-sm">
                                    @if($visi->judul)
                                        <div class="font-bold text-sky-200 text-sm mb-1">{{ $visi->judul }}</div>
                                    @endif
                                    <p class="text-sm text-slate-100/90 leading-relaxed">{{ $visi->isi }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Daftar Misi Sekolah -->
            @if($misiItems->isNotEmpty())
                <div class="space-y-6">
                    <div class="flex items-center justify-between reveal">
                        <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Misi Sekolah</h3>
                        <span class="text-xs font-semibold text-slate-500">{{ $misiItems->count() }} Poin Misi</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($misiItems as $index => $misi)
                            <div class="reveal reveal-delay-{{ ($index % 4) + 1 }} card-lift bg-white rounded-2xl border border-slate-200/90 p-6 flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-200 text-sky-700 font-extrabold text-sm flex items-center justify-center shrink-0">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="space-y-1.5">
                                    @if($misi->judul)
                                        <h4 class="font-bold text-slate-900 text-base">{{ $misi->judul }}</h4>
                                    @endif
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $misi->isi }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- 2. TENTANG SEKOLAH -->
    <section id="tentang-sekolah" class="py-20 sm:py-24 bg-white border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Foto & Kartu Sambutan Kepala Sekolah -->
                <div class="lg:col-span-5 reveal space-y-5">
                    <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200 bg-slate-100 aspect-[4/3]">
                        @if($setting->hero_image_url)
                            <img src="{{ $setting->hero_image_url }}"
                                 alt="Lingkungan {{ $setting->nama_sekolah }}"
                                 class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                        @endif
                        <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-slate-950/90 via-slate-950/45 to-transparent text-white">
                            <div class="text-xs uppercase tracking-wider text-sky-300 font-semibold">
                                {{ $setting->nama_yayasan }}
                            </div>
                            <div class="text-base font-bold">{{ $setting->nama_sekolah }}</div>
                        </div>
                    </div>

                    @if($setting->kepsek_sambutan)
                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 space-y-4">
                            <div class="flex items-center gap-3.5">
                                @if($setting->kepsek_foto_url)
                                    <img src="{{ $setting->kepsek_foto_url }}"
                                         alt="{{ $setting->kepsek_nama }}"
                                         class="w-12 h-12 rounded-full object-cover border border-slate-300 shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-sm shrink-0">
                                        KS
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-bold text-slate-900">{{ $setting->kepsek_nama ?? 'Kepala Sekolah' }}</div>
                                    <div class="text-xs text-slate-500">{{ $setting->kepsek_jabatan ?? 'Kepala Sekolah' }}</div>
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed italic">
                                "{{ $setting->kepsek_sambutan }}"
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Deskripsi Tentang Sekolah -->
                <div class="lg:col-span-7 reveal reveal-delay-1 space-y-6">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold uppercase tracking-wider">
                            {{ $setting->tentang_subjudul ?: 'Tentang Sekolah' }}
                        </span>
                        <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            {{ $setting->tentang_judul ?: 'Profil ' . $setting->nama_sekolah }}
                        </h2>
                    </div>

                    @if($setting->tentang_deskripsi)
                        <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                            {{ $setting->tentang_deskripsi }}
                        </div>
                    @endif

                    @if($setting->sejarah_singkat)
                        <div class="rounded-2xl bg-sky-50/70 border border-sky-200/80 p-5 space-y-1.5">
                            <div class="text-xs font-bold uppercase tracking-wider text-sky-800">Sejarah &amp; Latar Belakang</div>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $setting->sejarah_singkat }}</p>
                        </div>
                    @endif

                    <!-- Identitas Singkat -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        @if($setting->npsn)
                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="text-xs text-slate-500 font-medium">NPSN</div>
                                <div class="text-base font-bold text-slate-900 mt-0.5">{{ $setting->npsn }}</div>
                            </div>
                        @endif
                        @if($setting->akreditasi)
                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="text-xs text-slate-500 font-medium">Status Akreditasi</div>
                                <div class="text-base font-bold text-slate-900 mt-0.5">{{ $setting->akreditasi }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kartu Keunggulan Sekolah -->
            @if($keunggulanItems->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($keunggulanItems as $index => $item)
                        <div class="reveal reveal-delay-{{ ($index % 3) + 1 }} card-lift rounded-2xl bg-slate-50 border border-slate-200/90 p-6 space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 shadow-xs text-sky-600 flex items-center justify-center">
                                <x-highlight-icon :name="$item->ikon" class="w-6 h-6" />
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $item->judul }}</h3>
                            @if($item->deskripsi)
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->deskripsi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 3. ESKUL SEKOLAH -->
    <section id="eskul-sekolah" class="py-20 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                        Pengembangan Minat &amp; Bakat
                    </span>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Ekstrakurikuler Sekolah
                    </h2>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                        Wadah pembinaan karakter, kreativitas, sportivitas, dan kepemimpinan peserta didik di luar jam pelajaran.
                    </p>
                </div>

                @if($eskulCategories->count() > 1)
                    <div class="flex flex-wrap gap-2" id="eskul-filters">
                        <button type="button"
                                data-filter="all"
                                class="eskul-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-slate-900 text-white shadow-sm transition">
                            Semua
                        </button>
                        @foreach($eskulCategories as $cat)
                            <button type="button"
                                    data-filter="{{ $cat }}"
                                    class="eskul-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-700 border border-slate-200 hover:border-slate-300 transition">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($eskuls->isEmpty())
                <div class="rounded-3xl bg-white border border-slate-200 p-12 text-center text-slate-500 text-sm">
                    Data ekstrakurikuler belum ditambahkan. Silakan tambahkan melalui Back Office.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="eskul-grid">
                    @foreach($eskuls as $index => $eskul)
                        @php($eskulPayload = [
                            'nama' => $eskul->nama,
                            'kategori' => $eskul->kategori,
                            'pembina' => $eskul->pembina,
                            'jadwal' => $eskul->jadwal,
                            'lokasi' => $eskul->lokasi,
                            'deskripsi' => $eskul->deskripsi,
                            'foto' => $eskul->foto_url,
                        ])
                        <article data-category="{{ $eskul->kategori }}"
                                 data-eskul="{{ json_encode($eskulPayload) }}"
                                 class="eskul-card reveal reveal-delay-{{ ($index % 4) + 1 }} card-lift group bg-white rounded-3xl border border-slate-200/90 overflow-hidden flex flex-col cursor-pointer"
                                 onclick="openEskulModal(JSON.parse(this.dataset.eskul))">
                            <div class="relative aspect-[16/10] bg-slate-200 overflow-hidden">
                                @if($eskul->foto_url)
                                    <img src="{{ $eskul->foto_url }}"
                                         alt="{{ $eskul->nama }}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-slate-900 text-[11px] font-bold shadow-xs">
                                    {{ $eskul->kategori }}
                                </span>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-sky-700 transition-colors">
                                        {{ $eskul->nama }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ $eskul->deskripsi }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-slate-100 space-y-1.5 text-xs text-slate-500">
                                    @if($eskul->jadwal)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-sky-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="truncate">{{ $eskul->jadwal }}</span>
                                        </div>
                                    @endif
                                    @if($eskul->pembina)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span class="truncate">{{ $eskul->pembina }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 4. KEGIATAN SEKOLAH -->
    <section id="kegiatan-sekolah" class="py-20 sm:py-24 bg-white border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-indigo-100 text-indigo-800 text-xs font-bold uppercase tracking-wider">
                        Dokumentasi &amp; Agenda
                    </span>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Kegiatan Sekolah
                    </h2>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                        Kabar terbaru, momen kebersamaan, dan dokumentasi foto berbagai aktivitas di {{ $setting->nama_sekolah }}.
                    </p>
                </div>

                @if($activityCategories->count() > 1)
                    <div class="flex flex-wrap gap-2" id="activity-filters">
                        <button type="button"
                                data-filter="all"
                                class="activity-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-slate-900 text-white shadow-sm transition">
                            Semua
                        </button>
                        @foreach($activityCategories as $cat)
                            <button type="button"
                                    data-filter="{{ $cat }}"
                                    class="activity-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 hover:border-slate-300 transition">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($activities->isEmpty())
                <div class="rounded-3xl bg-slate-50 border border-slate-200 p-12 text-center text-slate-500 text-sm">
                    Belum ada kegiatan yang dipublikasikan. Silakan tambahkan melalui Back Office.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="activity-grid">
                    @foreach($activities as $index => $activity)
                        @php($galleryCount = $activity->photos->count())
                        <article data-category="{{ $activity->kategori }}"
                                 class="activity-card reveal reveal-delay-{{ ($index % 3) + 1 }} card-lift group bg-white rounded-3xl border border-slate-200/90 overflow-hidden flex flex-col">
                            <a href="{{ route('kegiatan.show', $activity->slug) }}" class="relative aspect-[16/10] bg-slate-200 overflow-hidden block">
                                @if($activity->foto_utama_url)
                                    <img src="{{ $activity->foto_utama_url }}"
                                         alt="{{ $activity->judul }}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                                <div class="absolute top-3 left-3 flex items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-white/95 text-slate-900 text-[11px] font-bold shadow-xs">
                                        {{ $activity->kategori }}
                                    </span>
                                    @if($activity->is_featured)
                                        <span class="px-2.5 py-1 rounded-full bg-amber-400 text-slate-950 text-[10px] font-extrabold uppercase tracking-wide">
                                            Sorotan
                                        </span>
                                    @endif
                                </div>
                                @if($galleryCount > 0)
                                    <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-slate-950/75 backdrop-blur-sm text-white text-[11px] font-semibold">
                                        +{{ $galleryCount }} Foto
                                    </span>
                                @endif
                            </a>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2.5">
                                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 font-medium">
                                        <span>{{ $activity->tanggal?->translatedFormat('d F Y') }}</span>
                                        @if($activity->lokasi)
                                            <span>&bull;</span>
                                            <span class="truncate">{{ $activity->lokasi }}</span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 leading-snug group-hover:text-sky-700 transition-colors">
                                        <a href="{{ route('kegiatan.show', $activity->slug) }}">
                                            {{ $activity->judul }}
                                        </a>
                                    </h3>
                                    <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ $activity->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($activity->deskripsi), 135) }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <a href="{{ route('kegiatan.show', $activity->slug) }}"
                                       class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 hover:text-sky-900 transition">
                                        <span>Baca Selengkapnya &amp; Galeri</span>
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Modal Detail Eskul -->
    <div id="eskul-modal"
         class="modal-shell fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4"
         onclick="if(event.target === this) closeEskulModal()">
        <div class="modal-panel w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
            <div class="relative aspect-[16/9] bg-slate-200">
                <img id="eskul-modal-img" src="" alt="" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                <span id="eskul-modal-cat" class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 text-slate-900 text-xs font-bold"></span>
                <button type="button"
                        onclick="closeEskulModal()"
                        aria-label="Tutup detail ekstrakurikuler"
                        class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-950/60 hover:bg-slate-950 text-white flex items-center justify-center transition">
                    &times;
                </button>
                <h3 id="eskul-modal-title" class="absolute bottom-4 left-5 right-5 text-2xl font-extrabold text-white"></h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                        <div class="text-slate-400 font-semibold">Pembina</div>
                        <div id="eskul-modal-pembina" class="text-slate-800 font-bold mt-0.5">-</div>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                        <div class="text-slate-400 font-semibold">Jadwal</div>
                        <div id="eskul-modal-jadwal" class="text-slate-800 font-bold mt-0.5">-</div>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                        <div class="text-slate-400 font-semibold">Lokasi</div>
                        <div id="eskul-modal-lokasi" class="text-slate-800 font-bold mt-0.5">-</div>
                    </div>
                </div>
                <p id="eskul-modal-desc" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function setupFilter(btnSelector, cardSelector) {
        const buttons = document.querySelectorAll(btnSelector);
        const cards = document.querySelectorAll(cardSelector);
        if (!buttons.length || !cards.length) return;

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                buttons.forEach((b) => {
                    const active = b === btn;
                    b.classList.remove('bg-slate-900', 'text-white', 'shadow-sm', 'font-bold', 'bg-white', 'bg-slate-50', 'text-slate-700', 'border', 'border-slate-200', 'font-semibold');
                    if (active) {
                        b.classList.add('bg-slate-900', 'text-white', 'shadow-sm', 'font-bold');
                    } else {
                        b.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200', 'font-semibold');
                    }
                });

                cards.forEach((card) => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    if (match) {
                        card.classList.remove('hidden');
                        requestAnimationFrame(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        });
                    } else {
                        card.classList.add('hidden');
                    }
                });
            });
        });
    }

    function openEskulModal(data) {
        const modal = document.getElementById('eskul-modal');
        document.getElementById('eskul-modal-title').textContent = data.nama || '';
        document.getElementById('eskul-modal-cat').textContent = data.kategori || '';
        document.getElementById('eskul-modal-pembina').textContent = data.pembina || '-';
        document.getElementById('eskul-modal-jadwal').textContent = data.jadwal || '-';
        document.getElementById('eskul-modal-lokasi').textContent = data.lokasi || '-';
        document.getElementById('eskul-modal-desc').textContent = data.deskripsi || '';
        const img = document.getElementById('eskul-modal-img');
        img.src = data.foto || '';
        img.alt = data.nama || '';
        modal.classList.add('is-open');
    }

    function closeEskulModal() {
        document.getElementById('eskul-modal')?.classList.remove('is-open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        setupFilter('.eskul-filter-btn', '.eskul-card');
        setupFilter('.activity-filter-btn', '.activity-card');

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeEskulModal();
            }
        });
    });
</script>
@endpush
