<?php

namespace App\Filament\Resources\PermintaanOutbounds\Schemas;

use App\Filament\Resources\PermintaanOutbounds\PermintaanOutboundResource;
use App\Models\PermintaanOutbound;
use Carbon\Carbon;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Throwable;

class PermintaanOutboundEditForm
{
    public static function makeAction(): Action
    {
        return Action::make('edit')
            ->label('Edit')
            ->icon(Heroicon::OutlinedPencilSquare)
            ->color('info')
            ->extraAttributes(['class' => 'whitespace-nowrap'])
            ->authorize(fn (PermintaanOutbound $record): bool => PermintaanOutboundResource::canEdit($record))
            ->modalHeading('Edit Data Permintaan Outbound')
            ->modalSubmitActionLabel('Simpan Perubahan')
            ->modalCancelActionLabel('Batal')
            ->modalWidth('2xl')
            ->fillForm(fn (PermintaanOutbound $record): array => [
                'jumlah_peserta' => $record->jumlah_peserta,
                'tanggal_mulai' => $record->tanggal_mulai?->toDateString(),
                'tanggal_selesai' => $record->tanggal_selesai?->toDateString(),
            ])
            ->schema([
                Section::make('Informasi Permintaan')
                    ->description('Data identitas, lokasi, dan status di bawah ini bersifat hanya-baca (tidak dapat diubah).')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('nama_lengkap_info')
                            ->label('Nama Lengkap')
                            ->state(fn (PermintaanOutbound $record): string => (string) $record->nama)
                            ->weight('semibold'),

                        TextEntry::make('perusahaan_info')
                            ->label('Nama Perusahaan')
                            ->state(fn (PermintaanOutbound $record): string => (string) $record->perusahaan),

                        TextEntry::make('whatsapp_info')
                            ->label('Nomor WhatsApp')
                            ->state(fn (PermintaanOutbound $record): string => (string) $record->whatsapp),

                        TextEntry::make('lokasi_info')
                            ->label('Lokasi Outbound')
                            ->badge()
                            ->color('gray')
                            ->state(fn (PermintaanOutbound $record): string => $record->lokasis->pluck('nama_lokasi')->implode(', ') ?: '-'),

                        TextEntry::make('tanggal_masuk_info')
                            ->label('Tanggal Permintaan Masuk')
                            ->state(fn (PermintaanOutbound $record): string => $record->created_at
                                ? Carbon::parse($record->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                                : '-'),

                        TextEntry::make('status_info')
                            ->label('Status Permintaan')
                            ->badge()
                            ->state(fn (PermintaanOutbound $record) => $record->status),
                    ]),

                Section::make('Data yang Dapat Diubah')
                    ->columns(2)
                    ->schema([
                        TextInput::make('jumlah_peserta')
                            ->label('Jumlah Peserta')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required()
                            ->suffix('orang')
                            ->columnSpanFull()
                            ->validationMessages([
                                'required' => 'Jumlah peserta wajib diisi.',
                                'numeric' => 'Jumlah peserta harus berupa angka.',
                                'integer' => 'Jumlah peserta harus berupa bilangan bulat.',
                                'min' => 'Jumlah peserta minimal 1 orang.',
                            ]),

                        DatePicker::make('tanggal_mulai')
                            ->label('Rencana Tanggal Mulai')
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->nullable()
                            ->rules(['nullable', 'date'])
                            ->validationMessages([
                                'date' => 'Rencana tanggal mulai harus berupa tanggal yang valid.',
                            ]),

                        DatePicker::make('tanggal_selesai')
                            ->label('Rencana Tanggal Selesai')
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->nullable()
                            ->minDate(fn (Get $get): mixed => $get('tanggal_mulai'))
                            ->rules([
                                'nullable',
                                'date',
                                fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                    $mulai = $get('tanggal_mulai');

                                    if (filled($value) && filled($mulai) && Carbon::parse($value)->lt(Carbon::parse($mulai))) {
                                        $fail('Rencana tanggal selesai tidak boleh lebih awal dari rencana tanggal mulai.');
                                    }
                                },
                            ])
                            ->validationMessages([
                                'date' => 'Rencana tanggal selesai harus berupa tanggal yang valid.',
                            ]),
                    ]),
            ])
            ->action(function (PermintaanOutbound $record, array $data): void {
                if (! PermintaanOutboundResource::canEdit($record)) {
                    Notification::make()
                        ->title('Akses ditolak')
                        ->body('Anda tidak memiliki izin untuk mengubah data permintaan ini.')
                        ->danger()
                        ->send();

                    return;
                }

                try {
                    // Enforce backend whitelist: only jumlah_peserta, tanggal_mulai, and tanggal_selesai may be updated.
                    $record->update([
                        'jumlah_peserta' => (int) $data['jumlah_peserta'],
                        'tanggal_mulai' => filled($data['tanggal_mulai'] ?? null) ? $data['tanggal_mulai'] : null,
                        'tanggal_selesai' => filled($data['tanggal_selesai'] ?? null) ? $data['tanggal_selesai'] : null,
                    ]);

                    $record->refresh();

                    Notification::make()
                        ->title('Data permintaan berhasil diperbarui')
                        ->body("Perubahan untuk {$record->nama} ({$record->perusahaan}) telah disimpan.")
                        ->success()
                        ->send();
                } catch (Throwable) {
                    Notification::make()
                        ->title('Gagal memperbarui data permintaan')
                        ->body('Terjadi kesalahan saat menyimpan perubahan. Silakan coba lagi.')
                        ->danger()
                        ->send();
                }
            });
    }
}
