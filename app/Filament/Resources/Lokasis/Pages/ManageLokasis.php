<?php

namespace App\Filament\Resources\Lokasis\Pages;

use App\Filament\Resources\Lokasis\LokasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageLokasis extends ManageRecords
{
    protected static string $resource = LokasiResource::class;

    protected static ?string $title = 'Lokasi Outbound';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Lokasi')
                ->icon(Heroicon::OutlinedPlus)
                ->modalHeading('Tambah Lokasi Outbound')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->successNotificationTitle('Lokasi berhasil ditambahkan'),
        ];
    }
}
