<?php

namespace App\Observers;

use App\Enums\StatusPermintaan;
use App\Enums\TipeAktivitas;
use App\Models\PermintaanOutbound;
use App\Models\RiwayatAktivitas;
use Filament\Facades\Filament;

class PermintaanOutboundObserver
{
    public function created(PermintaanOutbound $permintaan): void
    {
        RiwayatAktivitas::create([
            'permintaan_outbound_id' => $permintaan->id,
            'tipe' => TipeAktivitas::PermintaanBaru,
            'judul' => 'Permintaan Outbound Baru',
            'keterangan' => "{$permintaan->perusahaan} mengirimkan permintaan outbound.",
            'nama_pemohon' => $permintaan->nama,
            'perusahaan' => $permintaan->perusahaan,
            'admin_name' => $this->resolveAdminName(),
        ]);
    }

    public function updated(PermintaanOutbound $permintaan): void
    {
        $adminName = $this->resolveAdminName();
        $oleh = $adminName ? "oleh {$adminName}" : 'oleh admin';

        if ($permintaan->wasChanged('status')) {
            $oldRaw = $permintaan->getOriginal('status');
            $oldStatus = $oldRaw instanceof StatusPermintaan
                ? $oldRaw
                : StatusPermintaan::tryFrom((string) $oldRaw);

            $oldLabel = $oldStatus?->getLabel() ?? (string) $oldRaw;
            $newLabel = $permintaan->status?->getLabel() ?? (string) $permintaan->getAttribute('status');

            RiwayatAktivitas::create([
                'permintaan_outbound_id' => $permintaan->id,
                'tipe' => TipeAktivitas::StatusDiperbarui,
                'judul' => 'Status Permintaan Diperbarui',
                'keterangan' => "Status permintaan {$permintaan->perusahaan} berubah dari {$oldLabel} menjadi {$newLabel}.",
                'nama_pemohon' => $permintaan->nama,
                'perusahaan' => $permintaan->perusahaan,
                'admin_name' => $adminName,
            ]);
        }

        $changedFields = [];

        if ($permintaan->wasChanged('jumlah_peserta')) {
            $changedFields[] = 'jumlah peserta';
        }

        if ($permintaan->wasChanged('tanggal_mulai')) {
            $changedFields[] = 'rencana tanggal mulai';
        }

        if ($permintaan->wasChanged('tanggal_selesai')) {
            $changedFields[] = 'rencana tanggal selesai';
        }

        if ($changedFields !== []) {
            $bagian = implode(', ', $changedFields);

            RiwayatAktivitas::create([
                'permintaan_outbound_id' => $permintaan->id,
                'tipe' => TipeAktivitas::DataDiperbarui,
                'judul' => 'Data Permintaan Diperbarui',
                'keterangan' => "Data {$bagian} permintaan dari {$permintaan->perusahaan} telah diperbarui {$oleh}.",
                'nama_pemohon' => $permintaan->nama,
                'perusahaan' => $permintaan->perusahaan,
                'admin_name' => $adminName,
            ]);
        }
    }

    public function deleted(PermintaanOutbound $permintaan): void
    {
        $adminName = $this->resolveAdminName();
        $oleh = $adminName ? "oleh {$adminName}" : 'oleh admin';

        RiwayatAktivitas::create([
            'permintaan_outbound_id' => null,
            'tipe' => TipeAktivitas::PermintaanDihapus,
            'judul' => 'Permintaan Dihapus',
            'keterangan' => "Permintaan dari {$permintaan->perusahaan} telah dihapus {$oleh}.",
            'nama_pemohon' => $permintaan->nama,
            'perusahaan' => $permintaan->perusahaan,
            'admin_name' => $adminName,
        ]);
    }

    protected function resolveAdminName(): ?string
    {
        $user = Filament::auth()->user() ?? auth()->user();

        return $user?->getAttribute('name');
    }
}
