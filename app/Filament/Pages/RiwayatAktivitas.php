<?php

namespace App\Filament\Pages;

use App\Models\RiwayatAktivitas as RiwayatAktivitasModel;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;

class RiwayatAktivitas extends Page
{
    use WithPagination;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedBell;

    protected static ?string $navigationLabel = 'Riwayat Aktivitas';

    protected static ?string $title = 'Riwayat Aktivitas';

    protected static ?string $slug = 'riwayat-aktivitas';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.pages.riwayat-aktivitas';

    public function getAktivitasListProperty(): LengthAwarePaginator
    {
        return RiwayatAktivitasModel::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);
    }
}
