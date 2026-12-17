@php($school = $setting ?? $schoolSetting ?? \App\Models\SchoolSetting::current())
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $school->nama_sekolah)</title>
    <meta name="description" content="{{ $school->tagline ?? $school->nama_sekolah }}">
    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            scroll-padding-top: 84px;
        }

        /* Modern Page Entry Transition */
        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-transition {
            animation: pageFadeIn 0.65s var(--ease-out-expo) both;
        }

        /* Hero Staggered Entrance */
        @keyframes heroReveal {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-stagger-1 { animation: heroReveal 0.8s var(--ease-out-expo) 0.08s both; }
        .hero-stagger-2 { animation: heroReveal 0.85s var(--ease-out-expo) 0.18s both; }
        .hero-stagger-3 { animation: heroReveal 0.9s var(--ease-out-expo) 0.28s both; }
        .hero-stagger-4 { animation: heroReveal 0.95s var(--ease-out-expo) 0.38s both; }

        /* Gentle Hero Image Ken Burns Motion */
        @keyframes slowZoom {
            0% { transform: scale(1); }
            50% { transform: scale(1.06); }
            100% { transform: scale(1); }
        }

        .hero-bg-motion {
            animation: slowZoom 24s ease-in-out infinite;
        }

        /* Scroll Reveal Elements */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.75s var(--ease-out-expo),
                        transform 0.75s var(--ease-out-expo);
            will-change: opacity, transform;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 { transition-delay: 80ms; }
        .reveal-delay-2 { transition-delay: 160ms; }
        .reveal-delay-3 { transition-delay: 240ms; }
        .reveal-delay-4 { transition-delay: 320ms; }

        /* Modern Interactive Card Hover */
        .card-lift {
            transition: transform 0.38s var(--ease-out-expo),
                        box-shadow 0.38s var(--ease-out-expo),
                        border-color 0.3s ease;
        }

        .card-lift:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 45px -16px rgba(15, 23, 42, 0.16);
        }

        /* Navbar link active indicator */
        .nav-link {
            position: relative;
            transition: color 0.25s ease, background-color 0.25s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 14px;
            right: 14px;
            bottom: 4px;
            height: 2px;
            border-radius: 9999px;
            background: currentColor;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.3s var(--ease-out-expo);
        }

        .nav-link:hover::after,
        .nav-link.is-active::after {
            transform: scaleX(1);
        }

        /* Mobile Drawer Animation */
        .mobile-drawer {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.4s var(--ease-out-expo), opacity 0.3s ease;
        }

        .mobile-drawer.is-open {
            max-height: 360px;
            opacity: 1;
        }

        /* Modal & Lightbox Transitions */
        .modal-shell {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .modal-shell.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-panel {
            transform: scale(0.95) translateY(14px);
            transition: transform 0.38s var(--ease-out-expo);
        }

        .modal-shell.is-open .modal-panel {
            transform: scale(1) translateY(0);
        }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white">
    @php($isHome = request()->routeIs('home'))
    @php($menuPrefix = $isHome ? '' : route('home'))

    <!-- Minimal Glassmorphic Navigation Bar (Hanya 4 Menu Sesuai Permintaan) -->
    <header id="site-navbar"
            class="fixed top-0 inset-x-0 z-40 transition-all duration-500 {{ $isHome ? 'bg-slate-950/30 backdrop-blur-md border-b border-white/10 text-white' : 'bg-white/90 backdrop-blur-xl border-b border-slate-200/80 text-slate-900 shadow-sm' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 sm:h-20 flex items-center justify-between gap-4">
                <!-- Identitas Logo & Nama Sekolah -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group min-w-0">
                    @if($school->logo_url)
                        <img src="{{ $school->logo_url }}"
                             alt="Logo {{ $school->nama_sekolah }}"
                             class="w-11 h-11 rounded-xl object-cover bg-white p-0.5 shadow-md ring-1 ring-white/30 transition-transform duration-300 group-hover:scale-105 shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center font-extrabold text-sm shadow-md shrink-0">
                            MH
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-sm sm:text-base font-extrabold tracking-tight truncate">
                            {{ $school->nama_sekolah }}
                        </div>
                        <div id="navbar-subtitle" class="text-[11px] font-medium truncate {{ $isHome ? 'text-sky-200/90' : 'text-slate-500' }}">
                            {{ $school->nama_yayasan ?? 'Kabupaten Bogor' }}
                        </div>
                    </div>
                </a>

                <!-- Desktop Menu: Visi Misi, Tentang Sekolah, Eskul Sekolah, Kegiatan Sekolah, Raport -->
                <nav aria-label="Menu Utama" class="hidden md:flex items-center gap-1">
                    <a href="{{ $menuPrefix }}#visi-misi"
                       data-section="visi-misi"
                       class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold">
                        Visi Misi
                    </a>
                    <a href="{{ $menuPrefix }}#tentang-sekolah"
                       data-section="tentang-sekolah"
                       class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold">
                        Tentang Sekolah
                    </a>
                    <a href="{{ $menuPrefix }}#eskul-sekolah"
                       data-section="eskul-sekolah"
                       class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold">
                        Eskul Sekolah
                    </a>
                    <a href="{{ $menuPrefix }}#kegiatan-sekolah"
                       data-section="kegiatan-sekolah"
                       class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold">
                        Kegiatan Sekolah
                    </a>
                    <a href="{{ route('raport') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="ml-1.5 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-bold bg-sky-500 hover:bg-sky-400 text-white shadow-sm shadow-sky-500/25 transition-all duration-300 hover:-translate-y-0.5">
                        <span>Raport</span>
                        <svg class="w-3.5 h-3.5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </nav>

                <!-- Tombol Menu Mobile -->
                <button type="button"
                        id="mobile-menu-toggle"
                        aria-label="Buka menu navigasi"
                        class="md:hidden p-2.5 rounded-xl border transition {{ $isHome ? 'border-white/20 bg-white/10 hover:bg-white/20' : 'border-slate-200 bg-slate-100 hover:bg-slate-200' }}">
                    <svg id="mobile-icon-open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="mobile-icon-close" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-drawer" class="mobile-drawer md:hidden">
                <nav class="pb-4 pt-2 space-y-1 border-t {{ $isHome ? 'border-white/15' : 'border-slate-200' }}">
                    <a href="{{ $menuPrefix }}#visi-misi" class="mobile-nav-item block px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Visi Misi</a>
                    <a href="{{ $menuPrefix }}#tentang-sekolah" class="mobile-nav-item block px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Tentang Sekolah</a>
                    <a href="{{ $menuPrefix }}#eskul-sekolah" class="mobile-nav-item block px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Eskul Sekolah</a>
                    <a href="{{ $menuPrefix }}#kegiatan-sekolah" class="mobile-nav-item block px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Kegiatan Sekolah</a>
                    <a href="{{ route('raport') }}" target="_blank" rel="noopener noreferrer" class="mobile-nav-item flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-bold bg-sky-500/20 text-sky-300 hover:bg-sky-500/30">
                        <span>Raport</span>
                        <span>&#8599;</span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="page-transition">
        @yield('content')
    </main>

    <!-- Footer Elegan -->
    <footer class="bg-slate-950 text-slate-300 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        @if($school->logo_url)
                            <img src="{{ $school->logo_url }}" alt="Logo {{ $school->nama_sekolah }}"
                                 class="w-12 h-12 rounded-xl object-cover bg-white p-0.5 shadow shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold shrink-0">MH</div>
                        @endif
                        <div>
                            <div class="text-white font-bold text-base">{{ $school->nama_sekolah }}</div>
                            <div class="text-xs text-sky-300">{{ $school->nama_yayasan }}</div>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                        {{ $school->tagline }}
                    </p>
                </div>

                <div class="md:col-span-4 space-y-2.5 text-sm">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat &amp; Kontak</div>
                    @if($school->alamat)
                        <p class="text-slate-300 leading-relaxed">{{ $school->alamat }}</p>
                    @endif
                    @if($school->email)
                        <p class="text-sky-300">{{ $school->email }}</p>
                    @endif
                    @if($school->telepon && $school->telepon !== '(021) -')
                        <p class="text-slate-300">{{ $school->telepon }}</p>
                    @endif
                    @if($school->jam_operasional)
                        <p class="text-xs text-slate-400 pt-1">{{ $school->jam_operasional }}</p>
                    @endif
                </div>

                <div class="md:col-span-3 space-y-2.5 text-sm">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Navigasi</div>
                    <ul class="space-y-1.5">
                        <li><a href="{{ $menuPrefix }}#visi-misi" class="hover:text-white transition">Visi Misi</a></li>
                        <li><a href="{{ $menuPrefix }}#tentang-sekolah" class="hover:text-white transition">Tentang Sekolah</a></li>
                        <li><a href="{{ $menuPrefix }}#eskul-sekolah" class="hover:text-white transition">Eskul Sekolah</a></li>
                        <li><a href="{{ $menuPrefix }}#kegiatan-sekolah" class="hover:text-white transition">Kegiatan Sekolah</a></li>
                        <li><a href="{{ route('raport') }}" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:text-white transition">Raport &#8599;</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800/90 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div>&copy; {{ date('Y') }} {{ $school->nama_sekolah }}. Seluruh hak cipta dilindungi.</div>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-sky-300 transition">
                    Back Office Pengelola Website &rarr;
                </a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Scroll Reveal Observer
            const revealEls = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

                revealEls.forEach((el) => revealObserver.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            }

            // 2. Navbar Glass Transition on Scroll (Home Page)
            const navbar = document.getElementById('site-navbar');
            const subtitle = document.getElementById('navbar-subtitle');
            const isHomePage = @json($isHome);

            function syncNavbar() {
                if (!navbar || !isHomePage) return;
                if (window.scrollY > 48) {
                    navbar.classList.remove('bg-slate-950/30', 'border-white/10', 'text-white');
                    navbar.classList.add('bg-white/92', 'border-slate-200/80', 'text-slate-900', 'shadow-sm');
                    if (subtitle) {
                        subtitle.classList.remove('text-sky-200/90');
                        subtitle.classList.add('text-slate-500');
                    }
                } else {
                    navbar.classList.add('bg-slate-950/30', 'border-white/10', 'text-white');
                    navbar.classList.remove('bg-white/92', 'border-slate-200/80', 'text-slate-900', 'shadow-sm');
                    if (subtitle) {
                        subtitle.classList.add('text-sky-200/90');
                        subtitle.classList.remove('text-slate-500');
                    }
                }
            }

            if (isHomePage) {
                window.addEventListener('scroll', syncNavbar, { passive: true });
                syncNavbar();
            }

            // 3. Active Menu Scroll Spy
            const navLinks = document.querySelectorAll('.nav-link[data-section]');
            const sections = Array.from(navLinks)
                .map((link) => document.getElementById(link.dataset.section))
                .filter(Boolean);

            if (sections.length > 0 && 'IntersectionObserver' in window) {
                const sectionObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const id = entry.target.id;
                            navLinks.forEach((link) => {
                                link.classList.toggle('is-active', link.dataset.section === id);
                            });
                        }
                    });
                }, { rootMargin: '-35% 0px -50% 0px' });

                sections.forEach((sec) => sectionObserver.observe(sec));
            }

            // 4. Mobile Drawer Toggle
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const drawer = document.getElementById('mobile-drawer');
            const iconOpen = document.getElementById('mobile-icon-open');
            const iconClose = document.getElementById('mobile-icon-close');

            if (toggleBtn && drawer) {
                const closeDrawer = () => {
                    drawer.classList.remove('is-open');
                    iconOpen?.classList.remove('hidden');
                    iconClose?.classList.add('hidden');
                };

                toggleBtn.addEventListener('click', () => {
                    const willOpen = !drawer.classList.contains('is-open');
                    drawer.classList.toggle('is-open', willOpen);
                    iconOpen?.classList.toggle('hidden', willOpen);
                    iconClose?.classList.toggle('hidden', !willOpen);
                });

                drawer.querySelectorAll('.mobile-nav-item').forEach((item) => {
                    item.addEventListener('click', closeDrawer);
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
