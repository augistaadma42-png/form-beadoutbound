<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FormController extends Controller
{
    // Menampilkan halaman formulir
    public function index()
    {
        $lokasis = Lokasi::all();

        return view('hit-form', compact('lokasis'));
    }

    
    // Mengirim data formulir ke API
    public function store(Request $request)
    {
        // Mengambil token dari Cloudflare
        $token = $request->input('cf-turnstile-response');

        // Memastikan token tersedia
        if (!$token) {
            return back()
                ->with('error', 'Silakan selesaikan verifikasi Cloudflare terlebih dahulu.')
                ->withInput();
        }

        // Memverifikasi token ke server Cloudflare
        $verification = Http::asForm()
            ->timeout(10)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => config('services.cloudflare.turnstile_secret_key'),
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);

        // Memeriksa hasil verifikasi Cloudflare
        if (!$verification->successful() || !$verification->json('success')) {
            return back()
                ->with('error', 'Verifikasi Cloudflare gagal. Silakan coba lagi.')
                ->withInput();
        }

        // Jika Cloudflare berhasil, lanjut mengirim data ke API
        $response = Http::withHeaders([
            'X-API-KEY' => config('services.hit_form.key'),
        ])->post('http://127.0.0.1:8001/api/permintaan-outbound', $request->except('cf-turnstile-response'));
        if ($response->successful()) {
            return redirect()->route('hit-form')
                ->with('success', 'Permintaan berhasil dikirim!');
        }

        if ($response->status() === 422) {
            return back()
                ->withErrors($response->json('errors'))
                ->withInput();
        }

        return back()
            ->with('error', 'Gagal mengirim permintaan. Silakan coba lagi.')
            ->withInput();
    }

}