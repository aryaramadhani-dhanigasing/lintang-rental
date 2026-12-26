<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WhatsappTemplateController extends Controller
{
    public function index()
    {
        // Buat 3 template bawaan otomatis jika tabel masih kosong
        if (WhatsappTemplate::count() === 0) {
            WhatsappTemplate::insert([
                [
                    'slug'       => 'booking_created',
                    'title'      => 'Notifikasi Pesanan Dibuat & Tagihan',
                    'message'    => "Halo *{customer_name}*,\n\nTerima kasih telah memesan layanan *Lintang-Rental*.\nKode Booking: *{booking_code}*\nLayanan: {service_detail}\nTanggal: {start_date}\nTotal Tagihan: *{total_price}*\n\nSilakan selesaikan pembayaran agar pesanan Anda segera kami proses. Terima kasih!",
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'slug'       => 'payment_verified',
                    'title'      => 'Konfirmasi Pembayaran Lunas & E-Ticket',
                    'message'    => "Halo *{customer_name}*,\n\nPembayaran Anda untuk kode booking *{booking_code}* sebesar *{total_price}* telah kami *VERIFIKASI & LUNAS*.\n\nDetail Perjalanan:\n{service_detail}\nTanggal: {start_date}\n\nSimpan pesan ini sebagai bukti pemesanan resmi Lintang-Rental. Selamat menikmati perjalanan!",
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'slug'       => 'booking_cancelled',
                    'title'      => 'Pemberitahuan Pembatalan Pesanan',
                    'message'    => "Halo *{customer_name}*,\n\nMohon maaf, pesanan Anda dengan kode booking *{booking_code}* telah *DIBATALKAN*.\n\nJika ada pertanyaan atau butuh bantuan pemesanan ulang, silakan hubungi admin Lintang-Rental.",
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        $templates = WhatsappTemplate::latest()->get();

        return view('admin.whatsapp-templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.whatsapp-templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'slug'      => 'required|string|max:100|unique:whatsapp_templates,slug',
            'message'   => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        WhatsappTemplate::create([
            'title'     => $validated['title'],
            'slug'      => Str::slug($validated['slug'], '_'),
            'message'   => $validated['message'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.whatsapp-templates.index')
            ->with('success', 'Template WhatsApp berhasil ditambahkan.');
    }

    public function edit(WhatsappTemplate $whatsappTemplate)
    {
        return view('admin.whatsapp-templates.edit', compact('whatsappTemplate'));
    }

    public function update(Request $request, WhatsappTemplate $whatsappTemplate)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'slug'      => 'required|string|max:100|unique:whatsapp_templates,slug,' . $whatsappTemplate->id,
            'message'   => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $whatsappTemplate->update([
            'title'     => $validated['title'],
            'slug'      => Str::slug($validated['slug'], '_'),
            'message'   => $validated['message'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.whatsapp-templates.index')
            ->with('success', 'Template WhatsApp berhasil diperbarui.');
    }

    public function destroy(WhatsappTemplate $whatsappTemplate)
    {
        $whatsappTemplate->delete();

        return redirect()->route('admin.whatsapp-templates.index')
            ->with('success', 'Template WhatsApp berhasil dihapus.');
    }
}