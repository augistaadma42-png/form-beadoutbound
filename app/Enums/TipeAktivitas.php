<?php

namespace App\Enums;

enum TipeAktivitas: string
{
    case PermintaanBaru = 'permintaan_baru';
    case DataDiperbarui = 'data_diperbarui';
    case StatusDiperbarui = 'status_diperbarui';
    case PermintaanDihapus = 'permintaan_dihapus';

    public function getIcon(): string
    {
        return match ($this) {
            self::PermintaanBaru => 'heroicon-o-sparkles',
            self::DataDiperbarui => 'heroicon-o-pencil-square',
            self::StatusDiperbarui => 'heroicon-o-arrow-path',
            self::PermintaanDihapus => 'heroicon-o-trash',
        };
    }

    public function getIconContainerClasses(): string
    {
        return match ($this) {
            self::PermintaanBaru => 'bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-200',
            self::DataDiperbarui => 'bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-200',
            self::StatusDiperbarui => 'bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-200',
            self::PermintaanDihapus => 'bg-rose-50 text-rose-600 ring-1 ring-inset ring-rose-200',
        };
    }

    public function getBadgeLabel(): string
    {
        return match ($this) {
            self::PermintaanBaru => 'Permintaan Baru',
            self::DataDiperbarui => 'Pembaruan Data',
            self::StatusDiperbarui => 'Perubahan Status',
            self::PermintaanDihapus => 'Penghapusan',
        };
    }

    public function getBadgeClasses(): string
    {
        return match ($this) {
            self::PermintaanBaru => 'bg-blue-50 text-blue-700',
            self::DataDiperbarui => 'bg-amber-50 text-amber-700',
            self::StatusDiperbarui => 'bg-emerald-50 text-emerald-700',
            self::PermintaanDihapus => 'bg-rose-50 text-rose-700',
        };
    }
}
