<?php

namespace App\Filament\Resources\PermintaanOutbounds;

use App\Enums\StatusPermintaan;
use App\Filament\Resources\PermintaanOutbounds\Pages\ListPermintaanOutbounds;
use App\Filament\Resources\PermintaanOutbounds\Pages\ViewPermintaanOutbound;
use App\Filament\Resources\PermintaanOutbounds\Schemas\PermintaanOutboundInfolist;
use App\Filament\Resources\PermintaanOutbounds\Tables\PermintaanOutboundsTable;
use App\Models\PermintaanOutbound;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PermintaanOutboundResource extends Resource
{
    protected static ?string $model = PermintaanOutbound::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedInboxStack;

    protected static ?string $navigationLabel = 'Data Permintaan';

    protected static ?string $modelLabel = 'Permintaan Outbound';

    protected static ?string $pluralModelLabel = 'Data Permintaan';

    protected static ?string $slug = 'permintaan';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('lokasis');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && (bool) $user->is_admin;
    }

    public static function canDelete(Model $record): bool
    {
        $user = Filament::auth()->user();

        if (! $user instanceof User || ! $user->is_admin) {
            return false;
        }

        return $record instanceof PermintaanOutbound
            && $record->status === StatusPermintaan::TidakDeal;
    }

    public static function infolist(Schema $schema): Schema
    {
        return PermintaanOutboundInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PermintaanOutboundsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPermintaanOutbounds::route('/'),
            'view' => ViewPermintaanOutbound::route('/{record}'),
        ];
    }
}
