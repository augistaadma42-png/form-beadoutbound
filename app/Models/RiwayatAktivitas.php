<?php

namespace App\Models;

use App\Enums\TipeAktivitas;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatAktivitas extends Model
{
    protected $table = 'riwayat_aktivitas';

    protected $fillable = [
        'permintaan_outbound_id',
        'tipe',
        'judul',
        'keterangan',
        'nama_pemohon',
        'perusahaan',
        'admin_name',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipe' => TipeAktivitas::class,
        ];
    }

    public function permintaanOutbound(): BelongsTo
    {
        return $this->belongsTo(PermintaanOutbound::class);
    }

    public function getWaktuFormattedAttribute(): string
    {
        if (! $this->created_at) {
            return '-';
        }

        $waktu = Carbon::parse($this->created_at)->locale('id');

        if ($waktu->isToday()) {
            return 'Hari ini, ' . $waktu->format('H.i');
        }

        if ($waktu->isYesterday()) {
            return 'Kemarin, ' . $waktu->format('H.i');
        }

        return $waktu->translatedFormat('d M Y, H.i');
    }
}
