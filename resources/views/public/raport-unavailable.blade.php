@extends('layouts.public')

@section('title', 'Portal Raport — ' . $setting->nama_sekolah)

@section('content')
    <section class="min-h-[75vh] flex items-center justify-center pt-28 pb-20 px-4 bg-slate-50">
        <div class="max-w-xl w-full bg-white rounded-3xl border border-slate-200 shadow-lg p-8 text-center space-y-5">
            <div class="mx-auto w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-extrabold text-xl">
                !
            </div>
            <div class="space-y-2">
                <h1 class="text-2xl font-extrabold text-slate-900">Portal Raport Sedang Disiapkan</h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Aplikasi <strong>e-Rapor {{ $setting->nama_sekolah }}</strong> di
                    <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">{{ $localPath }}</code>
                    belum merespons di <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">{{ $targetUrl }}</code>.
                </p>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-left text-xs text-slate-600 space-y-1.5">
                <div class="font-bold text-slate-800">Langkah cepat menjalankan e-Rapor:</div>
                <div>1. Pastikan MySQL (Laragon/XAMPP) sudah aktif jika e-Rapor memakai MySQL.</div>
                <div>2. Jalankan <code class="font-semibold text-slate-800">jalankan-website-dan-raport.bat</code> di folder website sekolah, atau jalankan <code class="font-semibold text-slate-800">php artisan serve --port=8001</code> di folder e-Rapor.</div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('raport') }}"
                   class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold transition">
                    Coba Buka Lagi
                </a>
                <a href="{{ route('home') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
