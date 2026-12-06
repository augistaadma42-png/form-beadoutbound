<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum StatusPermintaan: string implements HasColor, HasIcon, HasLabel
{
    case Baru = 'BARU';
    case Diskusi = 'DISKUSI';
    case Deal = 'DEAL';
    case TidakDeal = 'TIDAK DEAL';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::Baru => 'Baru',
            self::Diskusi => 'Diskusi',
            self::Deal => 'Deal',
            self::TidakDeal => 'Tidak Deal',
        };
    }

    /**
     * @return string | array<string> | null
     */
    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Baru => 'info',
            self::Diskusi => 'warning',
            self::Deal => 'success',
            self::TidakDeal => 'danger',
        };
    }

    public function getIcon(): string | BackedEnum | Htmlable | null
    {
        return match ($this) {
            self::Baru => Heroicon::OutlinedSparkles,
            self::Diskusi => Heroicon::OutlinedChatBubbleLeftRight,
            self::Deal => Heroicon::OutlinedCheckCircle,
            self::TidakDeal => Heroicon::OutlinedXCircle,
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Baru => 'Permintaan baru telah diterima dan belum ditindaklanjuti.',
            self::Diskusi => 'Admin sedang berkomunikasi dengan pemohon mengenai kebutuhan outbound.',
            self::Deal => 'Pemohon setuju untuk menggunakan layanan BeAD Outbound.',
            self::TidakDeal => 'Pemohon memutuskan tidak melanjutkan layanan outbound.',
        };
    }
}
