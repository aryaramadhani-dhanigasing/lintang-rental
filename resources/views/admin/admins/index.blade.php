@extends('layouts.admin')

@section('title', 'Kelola Akun Admin')
@section('header', 'Kelola Akun Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-600">Kelola daftar administrator yang memiliki akses ke panel operasional Lintang-Rental.</p>
        <a href="{{ route('admin.admins.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm rounded-lg shadow-sm transition whitespace-nowrap">
            + Tambah Admin Baru
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-5">Nama Admin</th>
                        <th class="py-3.5 px-5">Email</th>
                        <th class="py-3.5 px-5">Tanggal Dibuat</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($admins as $admin)
                        @php
                            $isCurrent = $admin->id === auth()->id();
                            $isOnlyOne = $admins->count() <= 1;
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-5 font-semibold text-slate-900 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span>{{ $admin->name }}</span>
                                    @if ($isCurrent)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-verified-soft text-on-emerald-verified-soft">
                                            Akun Aktif Anda
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                {{ $admin->email }}
                            </td>
                            <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap tabular-nums">
                                {{ $admin->created_at ? $admin->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                            </td>
                            <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.admins.edit', $admin) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-semibold text-electric-cyan-hover bg-electric-cyan-soft hover:bg-electric-cyan hover:text-white rounded-md transition">
                                    Edit
                                </a>

                                @if (! $isCurrent && ! $isOnlyOne)
                                    <form action="{{ route('admin.admins.destroy', $admin) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Yakin ingin menghapus akun admin {{ $admin->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-md transition">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-block px-3 py-1.5 text-xs font-medium text-slate-400 bg-slate-100 rounded-md cursor-not-allowed"
                                          title="{{ $isCurrent ? 'Akun yang sedang login tidak dapat dihapus' : 'Minimal harus tersisa 1 akun admin' }}">
                                        Hapus
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 px-5 text-center text-slate-500">
                                Belum ada akun admin terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
