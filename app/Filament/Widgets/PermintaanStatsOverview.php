<?php

namespace App\Filament\Widgets;

use App\Enums\StatusPermintaan;
use App\Models\PermintaanOutbound;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PermintaanStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    /**
     * @var int | array<string, ?int> | null
     */
    protected int | array | null $columns = [
        'default' => 1,
        '@md' => 2,
        '@xl' => 5,
    ];

    protected function getStats(): array
    {
        $counts = PermintaanOutbound::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $baru = (int) ($counts[StatusPermintaan::Baru->value] ?? 0);
        $diskusi = (int) ($counts[StatusPermintaan::Diskusi->value] ?? 0);
        $deal = (int) ($counts[StatusPermintaan::Deal->value] ?? 0);
        $tidakDeal = (int) ($counts[StatusPermintaan::TidakDeal->value] ?? 0);
        $total = $baru + $diskusi + $deal + $tidakDeal;

        return [
            Stat::make('Total Permintaan', number_format($total, 0, ',', '.'))
                ->description('Seluruh permintaan masuk')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('primary'),

            Stat::make('Permintaan Baru', number_format($baru, 0, ',', '.'))
                ->description('Belum ditindaklanjuti')
                ->icon(Heroicon::OutlinedSparkles)
                ->color('info'),

            Stat::make('Permintaan Diskusi', number_format($diskusi, 0, ',', '.'))
                ->description('Sedang dalam komunikasi')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color('warning'),

            Stat::make('Permintaan Deal', number_format($deal, 0, ',', '.'))
                ->description('Disetujui menggunakan layanan')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success'),

            Stat::make('Permintaan Tidak Deal', number_format($tidakDeal, 0, ',', '.'))
                ->description('Tidak melanjutkan layanan')
                ->icon(Heroicon::OutlinedXCircle)
                ->color('danger'),
        ];
    }
}
