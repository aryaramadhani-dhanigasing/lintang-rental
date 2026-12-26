@extends('layouts.admin')

@section('title', 'Edit Template WhatsApp')
@section('header', 'Edit Template Pesan WhatsApp')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('admin.whatsapp-templates.update', $whatsappTemplate) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Template</label>
                <input type="text" name="title" value="{{ old('title', $whatsappTemplate->title) }}" required
                       class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Slug Sistem</label>
                <input type="text" name="slug" value="{{ old('slug', $whatsappTemplate->slug) }}" required
                       class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm font-mono">
                @error('slug') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Isi Pesan WhatsApp</label>
                <textarea name="message" rows="7" required
                          class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">{{ old('message', $whatsappTemplate->message) }}</textarea>
                <p class="text-xs text-slate-500 mt-1">
                    Placeholder: <code>{customer_name}</code>, <code>{booking_code}</code>, <code>{service_detail}</code>, <code>{start_date}</code>, <code>{total_price}</code>
                </p>
                @error('message') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $whatsappTemplate->is_active) ? 'checked' : '' }}
                       class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                <label for="is_active" class="text-sm text-slate-700">Aktifkan template ini</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.whatsapp-templates.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection