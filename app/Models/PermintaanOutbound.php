<?php

namespace App\Models;

use App\Enums\StatusPermintaan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanOutbound extends Model
{
    protected $fillable = [
        'nama',
        'perusahaan',
        'whatsapp',
        'jumlah_peserta',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $attributes = [
        'status' => StatusPermintaan::Baru->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_peserta' => 'integer',
            'status' => StatusPermintaan::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function lokasis(): BelongsToMany
    {
        return $this->belongsToMany(
            Lokasi::class,
            'lokasi_permintaan_outbound'
        );
    }

    public function riwayatAktivitas(): HasMany
    {
        return $this->hasMany(RiwayatAktivitas::class);
    }

    public function getWhatsappFormattedNumberAttribute(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp);

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $number = $this->whatsapp_formatted_number;

        if (! $number) {
            return null;
        }

        return 'https://wa.me/' . $number;
    }
}
