@extends('layouts.admin')

@section('title', 'Template WhatsApp')
@section('header', 'Manajemen Template Notifikasi WhatsApp')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-600">
            Kelola format pesan WhatsApp otomatis untuk tagihan, konfirmasi lunas, dan pembatalan pesanan.
        </p>
        <a href="{{ route('admin.whatsapp-templates.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg shadow-sm transition whitespace-nowrap">
            + Tambah Template
        </a>
    </div>

    <!-- Info Variabel Dinamis -->
    <div class="mb-6 p-4 rounded-xl bg-slate-800 text-slate-200 text-xs flex flex-wrap items-center gap-2">
        <span class="font-semibold text-amber-400">Placeholder Tersedia:</span>
        <code class="px-2 py-0.5 bg-slate-700 rounded">{customer_name}</code>
        <code class="px-2 py-0.5 bg-slate-700 rounded">{booking_code}</code>
        <code class="px-2 py-0.5 bg-slate-700 rounded">{service_detail}</code>
        <code class="px-2 py-0.5 bg-slate-700 rounded">{start_date}</code>
        <code class="px-2 py-0.5 bg-slate-700 rounded">{total_price}</code>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($templates as $template)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">{{ $template->title }}</h3>
                            <span class="inline-block mt-1 font-mono text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                                {{ $template->slug }}
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $template->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                            {{ $template->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-3 p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700 whitespace-pre-line font-sans leading-relaxed">
                        {{ $template->message }}
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <a href="{{ route('admin.whatsapp-templates.edit', $template) }}"
                       class="px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-md transition">
                        Edit
                    </a>
                    <form action="{{ route('admin.whatsapp-templates.destroy', $template) }}" method="POST"
                          onsubmit="return confirm('Hapus template WhatsApp ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-md transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                Belum ada template WhatsApp.
            </div>
        @endforelse
    </div>
@endsection