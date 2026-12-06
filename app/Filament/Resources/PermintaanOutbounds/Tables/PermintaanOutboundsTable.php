<?php

namespace App\Filament\Resources\PermintaanOutbounds\Tables;

use App\Enums\StatusPermintaan;
use App\Filament\Resources\PermintaanOutbounds\PermintaanOutboundResource;
use App\Filament\Resources\PermintaanOutbounds\Schemas\PermintaanOutboundEditForm;
use App\Models\PermintaanOutbound;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class PermintaanOutboundsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->searchPlaceholder('Cari nama, Lokasi atau perusahaan...')
            ->columns([
                TextColumn::make('nomor')
                    ->label('Nomor')
                    ->rowIndex()
                    ->alignCenter(),

                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->extraAttributes([
                        'style' => 'color: #12376E !important;',
                    ]),

                TextColumn::make('perusahaan')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('whatsapp')
                    ->label('Nomor WhatsApp')
                    ->copyable()
                    ->copyMessage('Nomor WhatsApp disalin'),

                TextColumn::make('jumlah_peserta')
                    ->label('Jumlah Peserta')
                    ->numeric()
                    ->suffix(' orang')
                    ->sortable()
                    ->alignEnd(),

                TextColumn::make('lokasis.nama_lokasi')
                    ->label('Lokasi Outbound')
                    ->badge()
                    ->searchable()
                    ->color('pink')
                    ->placeholder('-'),

                TextColumn::make('tanggal_mulai')
                    ->label('Rencana Tanggal Mulai')
                    ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y') : '-')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('tanggal_selesai')
                    ->label('Rencana Tanggal Selesai')
                    ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y') : '-')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('Tanggal Permintaan Masuk')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Permintaan')
                    ->placeholder('Semua Status')
                    ->options(StatusPermintaan::class),

                Filter::make('tanggal_masuk')
                    ->label('Tanggal Permintaan Masuk')
                    ->schema([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->native(false)
                            ->displayFormat('d M Y'),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->native(false)
                            ->displayFormat('d M Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'] ?? null,
                                fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'] ?? null,
                                fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['dari_tanggal'] ?? null) {
                            $indicators['dari_tanggal'] = 'Dari: ' . Carbon::parse($data['dari_tanggal'])->translatedFormat('d M Y');
                        }

                        if ($data['sampai_tanggal'] ?? null) {
                            $indicators['sampai_tanggal'] = 'Sampai: ' . Carbon::parse($data['sampai_tanggal'])->translatedFormat('d M Y');
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([
                PermintaanOutboundEditForm::makeAction(),

                Action::make('ubahStatus')
                    ->label('Ubah Status')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('primary')
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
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

                        Notification::make()
                            ->title('Status permintaan berhasil diperbarui')
                            ->body("Status untuk {$record->nama} ({$record->perusahaan}) diubah menjadi {$record->status->getLabel()}.")
                            ->success()
                            ->send();
                    }),

                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                    ->color('success')
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->url(fn (PermintaanOutbound $record): ?string => $record->whatsapp_url)
                    ->openUrlInNewTab()
                    ->visible(fn (PermintaanOutbound $record): bool => filled($record->whatsapp_url)),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->visible(fn (PermintaanOutbound $record): bool => $record->status === StatusPermintaan::TidakDeal)
                    ->authorize(fn (PermintaanOutbound $record): bool => PermintaanOutboundResource::canDelete($record))
                    ->modalHeading('Hapus Data Permintaan')
                    ->modalDescription(fn (PermintaanOutbound $record): string => "Apakah Anda yakin ingin menghapus permintaan dari {$record->nama} ({$record->perusahaan})? Data permintaan ini akan dihapus secara permanen dan tidak dapat dikembalikan.")
                    ->modalSubmitActionLabel('Ya, Hapus Permanen')
                    ->modalCancelActionLabel('Batal')
                    ->using(fn (PermintaanOutbound $record): bool => DB::transaction(function () use ($record): bool {
                        $record->lokasis()->detach();

                        return (bool) $record->delete();
                    }))
                    ->successNotificationTitle('Data permintaan berhasil dihapus secara permanen'),
            ])
            ->emptyStateHeading('Belum ada data permintaan')
            ->emptyStateDescription('Permintaan yang dikirim melalui formulir pendaftaran BeAD Outbound akan muncul di sini.');
    }
}
