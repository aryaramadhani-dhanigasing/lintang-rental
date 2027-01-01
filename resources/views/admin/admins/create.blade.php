@extends('layouts.admin')

@section('title', 'Tambah Akun Admin')
@section('header', 'Tambah Akun Admin Baru')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.admins.index') }}"
           class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Akun Admin
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('admin.admins.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Lengkap Admin <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Admin 2 - Operasional Bus"
                       class="w-full rounded-lg border-slate-300 focus:border-electric-cyan focus:ring-electric-cyan text-sm">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email Admin <span class="text-rose-500">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="contoh@lintangrental.com"
                       class="w-full rounded-lg border-slate-300 focus:border-electric-cyan focus:ring-electric-cyan text-sm">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           minlength="8"
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-lg border-slate-300 focus:border-electric-cyan focus:ring-electric-cyan text-sm">
                    @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                        Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           minlength="8"
                           placeholder="Ulangi kata sandi"
                           class="w-full rounded-lg border-slate-300 focus:border-electric-cyan focus:ring-electric-cyan text-sm">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <a href="{{ route('admin.admins.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-white bg-electric-cyan hover:bg-electric-cyan-hover rounded-lg shadow-sm transition">
                    Simpan Akun Admin
                </button>
            </div>
        </form>
    </div>
@endsection
