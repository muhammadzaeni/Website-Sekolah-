@php($school = $schoolSetting ?? \App\Models\SchoolSetting::current())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Back Office') — {{ $school->nama_sekolah }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .admin-fade { animation: fadeUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) both; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Sidebar -->
    <aside id="admin-sidebar" class="w-full lg:w-68 bg-slate-900 text-slate-100 shrink-0 flex flex-col">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if($school->logo_url)
                    <img src="{{ $school->logo_url }}" alt="Logo" class="w-10 h-10 rounded-xl object-cover bg-white p-0.5 shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-sky-600 text-white font-bold flex items-center justify-center shrink-0">MH</div>
                @endif
                <div class="min-w-0">
                    <div class="text-xs font-extrabold tracking-wide truncate">{{ $school->nama_sekolah }}</div>
                    <div class="text-[11px] text-sky-300">Back Office CMS</div>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('admin-nav').classList.toggle('hidden')"
                    class="lg:hidden p-2 rounded-lg bg-slate-800 text-slate-200 text-xs font-semibold">
                Menu
            </button>
        </div>

        <nav id="admin-nav" class="hidden lg:flex flex-1 flex-col px-3 py-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Dashboard</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider font-bold text-slate-500">Konten Website</div>

            <a href="{{ route('admin.visi-misi.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.visi-misi.*') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Visi &amp; Misi</span>
            </a>

            <a href="{{ route('admin.tentang.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.tentang.*') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Tentang Sekolah</span>
            </a>

            <a href="{{ route('admin.eskul.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.eskul.*') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Eskul Sekolah</span>
            </a>

            <a href="{{ route('admin.kegiatan.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.kegiatan.*') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Kegiatan &amp; Foto</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider font-bold text-slate-500">Pengaturan</div>

            <a href="{{ route('admin.sekolah.edit') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.sekolah.*') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Identitas, Logo &amp; Hero</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-sky-600 text-white font-semibold shadow-md' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Akun Admin</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 text-[11px] text-slate-400">
            Semua perubahan langsung tampil di website publik tanpa coding.
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-5 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">@yield('header', 'Dashboard')</h1>
                <p class="text-xs text-slate-500">@yield('subheader', 'Back Office Pengelola Website ' . $school->nama_sekolah)</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('home') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                    <span>Lihat Website Publik</span>
                    <span>&#8599;</span>
                </a>

                <div class="pl-3 border-l border-slate-200 flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-500">{{ auth()->user()->username }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 p-5 sm:p-8 space-y-6 admin-fade">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm flex items-center justify-between gap-3">
                    <span class="font-medium">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="font-bold text-emerald-700">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm flex items-center justify-between gap-3">
                    <span class="font-medium">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="font-bold text-rose-700">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm space-y-1">
                    <div class="font-bold">Terjadi kesalahan input:</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
