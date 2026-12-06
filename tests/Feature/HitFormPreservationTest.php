<?php

namespace Tests\Feature;

use App\Enums\StatusPermintaan;
use App\Models\Lokasi;
use App\Models\PermintaanOutbound;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HitFormPreservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_hit_form_displays_locations_and_turnstile(): void
    {
        Lokasi::create(['nama_lokasi' => 'Surabaya']);
        Lokasi::create(['nama_lokasi' => 'Tulungagung']);

        $this->get('/hit-form')
            ->assertOk()
            ->assertSee('Surabaya')
            ->assertSee('Tulungagung')
            ->assertSee('cf-turnstile');
    }

    public function test_public_hit_form_requires_cloudflare_turnstile_verification(): void
    {
        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);

        $this->from('/hit-form')
            ->post('/hit-form', [
                'nama' => 'Test User',
                'perusahaan' => 'PT Test',
                'whatsapp' => '081234567890',
                'jumlah_peserta' => 20,
                'lokasi_ids' => [$lokasi->id],
                'tanggal_mulai' => now()->addDays(2)->toDateString(),
                'tanggal_selesai' => now()->addDays(3)->toDateString(),
            ])
            ->assertRedirect('/hit-form')
            ->assertSessionHas('error', 'Silakan selesaikan verifikasi Cloudflare terlebih dahulu.');
    }

    public function test_public_hit_form_handles_failed_turnstile_verification(): void
    {
        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        $this->from('/hit-form')
            ->post('/hit-form', [
                'nama' => 'Test User',
                'perusahaan' => 'PT Test',
                'whatsapp' => '081234567890',
                'jumlah_peserta' => 20,
                'lokasi_ids' => [$lokasi->id],
                'tanggal_mulai' => now()->addDays(2)->toDateString(),
                'tanggal_selesai' => now()->addDays(3)->toDateString(),
                'cf-turnstile-response' => 'invalid-token',
            ])
            ->assertRedirect('/hit-form')
            ->assertSessionHas('error', 'Verifikasi Cloudflare gagal. Silakan coba lagi.');
    }

    public function test_public_hit_form_submits_after_successful_turnstile_verification(): void
    {
        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
            'http://127.0.0.1:8001/api/permintaan-outbound' => Http::response(['message' => 'Permintaan berhasil disimpan!'], 201),
        ]);

        $this->post('/hit-form', [
            'nama' => 'Test User',
            'perusahaan' => 'PT Test',
            'whatsapp' => '081234567890',
            'jumlah_peserta' => 20,
            'lokasi_ids' => [$lokasi->id],
            'tanggal_mulai' => now()->addDays(2)->toDateString(),
            'tanggal_selesai' => now()->addDays(3)->toDateString(),
            'cf-turnstile-response' => 'valid-token',
        ])
            ->assertRedirect('/hit-form')
            ->assertSessionHas('success', 'Permintaan berhasil dikirim!');
    }

    public function test_api_endpoints_require_valid_api_key_and_default_new_request_to_baru(): void
    {
        config()->set('services.hit_form.key', 'test-secret-api-key');
        config()->set('services.mail_notification.to', 'admin@example.com');
        Mail::fake();

        $lokasi = Lokasi::create(['nama_lokasi' => 'Kediri']);

        // Missing or wrong API Key
        $this->getJson('/api/lokasi')->assertUnauthorized();
        $this->getJson('/api/lokasi', ['X-API-KEY' => 'wrong-key'])->assertUnauthorized();
        $this->postJson('/api/permintaan-outbound', [])->assertUnauthorized();

        // Valid API Key on GET /api/lokasi
        $this->getJson('/api/lokasi', ['X-API-KEY' => 'test-secret-api-key'])
            ->assertOk()
            ->assertJsonFragment(['nama_lokasi' => 'Kediri']);

        // Validation: tanggal_selesai cannot be earlier than tanggal_mulai
        $this->postJson('/api/permintaan-outbound', [
            'nama' => 'Dewi Lestari',
            'perusahaan' => 'PT Harmoni',
            'whatsapp' => '081234567899',
            'jumlah_peserta' => 35,
            'tanggal_mulai' => now()->addDays(6)->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
            'lokasi_ids' => [$lokasi->id],
        ], ['X-API-KEY' => 'test-secret-api-key'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['tanggal_selesai']);

        // Valid API Key on POST /api/permintaan-outbound
        $tanggalMulai = now()->addDays(5)->toDateString();
        $tanggalSelesai = now()->addDays(6)->toDateString();

        $response = $this->postJson('/api/permintaan-outbound', [
            'nama' => 'Dewi Lestari',
            'perusahaan' => 'PT Harmoni',
            'whatsapp' => '081234567899',
            'jumlah_peserta' => 35,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'lokasi_ids' => [$lokasi->id],
        ], ['X-API-KEY' => 'test-secret-api-key']);

        $response->assertCreated();

        $permintaan = PermintaanOutbound::where('nama', 'Dewi Lestari')->firstOrFail();

        $this->assertSame($tanggalMulai, $permintaan->tanggal_mulai->toDateString());
        $this->assertSame($tanggalSelesai, $permintaan->tanggal_selesai->toDateString());
        $this->assertSame(StatusPermintaan::Baru, $permintaan->status);
        $this->assertSame('BARU', $permintaan->getRawOriginal('status'));
        $this->assertTrue($permintaan->lokasis->contains($lokasi));
    }
}
