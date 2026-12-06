<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\PermintaanOutbound;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PermintaanOutboundController extends Controller
{
    // Mengambil daftar lokasi
    public function getLokasi()
    {
        $lokasi = Lokasi::all();

        return response()->json([
            'message' => 'Berhasil mengambil data lokasi',
            'data' => $lokasi
        ]);
    }

    // Menyimpan data formulir
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'jumlah_peserta' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'lokasi_ids' => 'required|array|min:1',
            'lokasi_ids.*' => 'required|exists:lokasis,id',
        ]);

       $permintaan = PermintaanOutbound::create([
            'nama' => $validated['nama'],
            'perusahaan' => $validated['perusahaan'],
            'whatsapp' => $validated['whatsapp'],
            'jumlah_peserta' => $validated['jumlah_peserta'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
        ]);

        $permintaan->lokasis()->sync($validated['lokasi_ids']);

        // Mengambil data permintaan beserta lokasi
        $permintaan->load('lokasis');

        // Mengambil nama lokasi
        $namaLokasi = $permintaan->lokasis
            ->pluck('nama_lokasi')
            ->implode(', ');

        // Mengirim notifikasi email
        try {
            Mail::send('emails.permintaan-outbound', [
                'permintaan' => $permintaan,
                'namaLokasi' => $namaLokasi,
            ], function ($message) {
                $message->to(config('services.mail_notification.to'))
                    ->subject('Notifikasi Permintaan Outbound Baru! - BeAD Outbound');
            });

        } catch (\Throwable $e) {
            Log::error('Gagal mengirim notifikasi email HIT Form: ' . $e->getMessage());
        }
        
        return response()->json([
            'message' => 'Permintaan berhasil disimpan!',
            'data' => $permintaan
        ], 201);

    }
}