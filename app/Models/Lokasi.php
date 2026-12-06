<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lokasi extends Model
{
    protected $fillable = [
        'nama_lokasi',
    ];

    public function permintaanOutbounds(): BelongsToMany
    {
        return $this->belongsToMany(
            PermintaanOutbound::class,
            'lokasi_permintaan_outbound'
        );
    }
}