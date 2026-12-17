@extends('layouts.admin')

@section('title', 'Kelola Akun Admin')
@section('header', 'Manajemen Akun Admin Back Office')
@section('subheader', 'Tambah atau ubah akun pengelola website sekolah')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900">+ Tambah Akun Admin Baru</h2>
        <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username *</label>
                <input type="text" name="username" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                <input type="password" name="password" required minlength="6" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">
                    + Tambah Admin
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nama &amp; Username</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Password Baru (Opsional)</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-5 py-3" colspan="5">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
                                    <form action="{{ route('admin.users.update', $user) }}" method="POST"
                                          class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-4 gap-2.5 items-center">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $user->name }}" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold">
                                        <input type="text" name="username" value="{{ $user->username }}" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                                        <input type="email" name="email" value="{{ $user->email }}" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                                        <div class="flex gap-2">
                                            <input type="password" name="password" placeholder="Kosongkan jika tetap" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-600 text-white text-xs font-bold shrink-0">Simpan</button>
                                        </div>
                                    </form>

                                    <div class="lg:col-span-3 flex items-center justify-end gap-2">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-semibold hover:bg-slate-50">
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                  onsubmit="return confirm('Hapus admin {{ $user->username }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
