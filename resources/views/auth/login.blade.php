@php($school = $setting ?? \App\Models\SchoolSetting::current())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Back Office - {{ $school->nama_sekolah }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(18px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideLeft {
            0% { opacity: 0; transform: translateX(22px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        .anim-up-1 { animation: fadeSlideUp 0.65s ease-out both; }
        .anim-up-2 { animation: fadeSlideUp 0.75s ease-out 0.12s both; }
        .anim-up-3 { animation: fadeSlideUp 0.8s ease-out 0.24s both; }
        .anim-card { animation: fadeSlideLeft 0.75s ease-out 0.15s both; }
    </style>
</head>
<body class="min-h-screen relative bg-slate-900 text-white antialiased overflow-x-hidden flex flex-col justify-between"
      @if($school->hero_image_url)
      style="background-image: url('{{ $school->hero_image_url }}'); background-size: cover; background-position: center; background-attachment: fixed;"
      @endif>

    <div class="fixed inset-0 bg-gradient-to-br from-slate-950/80 via-slate-900/55 to-slate-950/85 pointer-events-none"></div>

    <main class="relative z-10 flex-1 flex items-center py-10 px-4 sm:px-8 lg:px-14">
        <div class="w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

            <!-- Identitas Sekolah -->
            <div class="lg:col-span-7 space-y-6">
                <div class="flex items-center gap-3.5 anim-up-1">
                    @if($school->logo_url)
                        <img src="{{ $school->logo_url }}" alt="Logo {{ $school->nama_sekolah }}"
                             class="w-14 h-14 rounded-xl object-cover bg-white/95 p-0.5 shadow-lg ring-2 ring-white/30 shrink-0">
                    @else
                        <div class="w-14 h-14 rounded-xl bg-sky-500 flex items-center justify-center font-bold text-lg text-white shadow-lg ring-2 ring-white/30 shrink-0">
                            MH
                        </div>
                    @endif
                    <div>
                        <div class="text-[11px] uppercase tracking-widest text-sky-200 font-semibold">
                            Back Office Website Sekolah
                        </div>
                        <div class="text-base sm:text-lg font-bold text-white leading-tight">
                            {{ $school->nama_sekolah }}
                        </div>
                        <div class="text-xs text-slate-200">
                            {{ $school->nama_yayasan }}
                        </div>
                    </div>
                </div>

                <div class="space-y-3 anim-up-2">
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight drop-shadow-md">
                        Portal Admin<br>
                        <span class="text-sky-300">{{ $school->nama_sekolah }}</span>
                    </h1>
                    <p class="text-sm sm:text-base text-slate-100/90 max-w-lg leading-relaxed drop-shadow">
                        Kelola seluruh konten website sekolah — mulai dari Visi &amp; Misi, Tentang Sekolah, Ekstrakurikuler, hingga Kegiatan &amp; Galeri Foto — langsung tanpa coding.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5 text-xs anim-up-3">
                    <a href="{{ route('home') }}"
                       class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-white font-semibold transition">
                        &larr; Kembali ke Website Sekolah
                    </a>
                </div>
            </div>

            <!-- Card Login -->
            <div class="lg:col-span-5 flex justify-center lg:justify-end anim-card">
                <div class="w-full max-w-md bg-slate-900/50 backdrop-blur-xl border border-white/25 rounded-2xl shadow-2xl p-6 sm:p-8 space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Masuk Back Office</h2>
                        <p class="text-xs sm:text-sm text-slate-200/90 mt-1">
                            Silakan login untuk mengelola konten website sekolah
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="bg-emerald-500/25 border border-emerald-300/50 text-emerald-100 text-xs sm:text-sm px-3.5 py-2.5 rounded-xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-rose-500/25 border border-rose-300/50 text-rose-100 text-xs sm:text-sm px-3.5 py-2.5 rounded-xl">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-medium text-slate-100 mb-1.5">Username atau Email</label>
                            <input type="text"
                                   name="username"
                                   value="{{ old('username') }}"
                                   required
                                   autofocus
                                   placeholder="Masukkan username atau email"
                                   class="w-full rounded-xl bg-white/20 border border-white/30 px-3.5 py-2.5 text-sm text-white placeholder-white/60 focus:bg-white/25 focus:ring-2 focus:ring-sky-400 focus:border-sky-400 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-100 mb-1.5">Password</label>
                            <div class="relative">
                                <input type="password"
                                       id="password-input"
                                       name="password"
                                       required
                                       placeholder="••••••••"
                                       class="w-full rounded-xl bg-white/20 border border-white/30 pl-3.5 pr-10 py-2.5 text-sm text-white placeholder-white/60 focus:bg-white/25 focus:ring-2 focus:ring-sky-400 focus:border-sky-400 outline-none transition">
                                <button type="button"
                                        onclick="togglePasswordVisibility()"
                                        aria-label="Tampilkan password"
                                        class="absolute inset-y-0 right-0 px-3 flex items-center text-white/75 hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs text-slate-200 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="rounded border-white/30 bg-white/20 text-sky-500">
                            <span>Ingat sesi login saya</span>
                        </label>

                        <button type="submit"
                                class="w-full bg-sky-600 hover:bg-sky-500 text-white font-semibold py-2.5 px-4 rounded-xl text-sm shadow-lg shadow-sky-600/30 transition">
                            Masuk Back Office
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password-input');
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }
    </script>
</body>
</html>
