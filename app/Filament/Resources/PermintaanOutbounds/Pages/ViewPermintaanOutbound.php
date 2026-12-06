<?php

namespace App\Filament\Resources\PermintaanOutbounds\Pages;

use App\Enums\StatusPermintaan;
use App\Filament\Resources\PermintaanOutbounds\PermintaanOutboundResource;
use App\Filament\Resources\PermintaanOutbounds\Schemas\PermintaanOutboundEditForm;
use App\Models\PermintaanOutbound;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewPermintaanOutbound extends ViewRecord
{
    protected static string $resource = PermintaanOutboundResource::class;

    protected static ?string $title = 'Detail Permintaan Outbound';

    protected function getHeaderActions(): array
    {
        return [
            PermintaanOutboundEditForm::makeAction(),

            Action::make('whatsapp')
                ->label('Hubungi via WhatsApp')
                ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                ->color('success')
                ->url(fn (PermintaanOutbound $record): ?string => $record->whatsapp_url)
                ->openUrlInNewTab()
                ->visible(fn (PermintaanOutbound $record): bool => filled($record->whatsapp_url)),

            Action::make('ubahStatus')
                ->label('Ubah Status')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('primary')
                ->modalHeading('Perbarui Status Permintaan')
                ->modalSubmitActionLabel('Simpan Status')
                ->modalCancelActionLabel('Batal')
                ->fillForm(fn (PermintaanOutbound $record): array => [
                    'status' => $record->status?->value ?? StatusPermintaan::Baru->value,
                ])
                ->schema([
                    Select::make('status')
                        ->label('Status Permintaan')
                        ->options(StatusPermintaan::class)
                        ->required()
                        ->native(false),
                ])
                ->action(function (PermintaanOutbound $record, array $data): void {
                    $record->update([
                        'status' => $data['status'],
                    ]);

                    $record->refresh();

                    Notification::make()
                        ->title('Status permintaan berhasil diperbarui')
                        ->body("Status permintaan sekarang: {$record->status->getLabel()}.")
                        ->success()
                        ->send();
                }),
        ];
    }
}
