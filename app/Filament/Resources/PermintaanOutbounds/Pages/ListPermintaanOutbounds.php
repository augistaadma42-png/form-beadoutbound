<?php

namespace App\Filament\Resources\PermintaanOutbounds\Pages;

use App\Filament\Resources\PermintaanOutbounds\PermintaanOutboundResource;
use Filament\Resources\Pages\ListRecords;

class ListPermintaanOutbounds extends ListRecords
{
    protected static string $resource = PermintaanOutboundResource::class;

    protected static ?string $title = 'Data Permintaan';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
