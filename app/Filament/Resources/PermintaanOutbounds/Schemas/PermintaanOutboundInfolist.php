<?php

namespace App\Filament\Resources\PermintaanOutbounds\Schemas;

use App\Models\PermintaanOutbound;
use Carbon\Carbon;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PermintaanOutboundInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'lg' => 2,
            ])
            ->components([
                Section::make('Informasi Pemohon & Perusahaan')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('nama')
                            ->label('Nama Pemohon')
                            ->weight('semibold'),

                        TextEntry::make('perusahaan')
                            ->label('Nama Perusahaan'),

                        TextEntry::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->copyable()
                            ->copyMessage('Nomor WhatsApp disalin'),

                        TextEntry::make('status')
                            ->label('Status Permintaan Saat Ini')
                            ->badge(),
                    ]),

                Section::make('Detail Kegiatan Outbound')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('jumlah_peserta')
                            ->label('Jumlah Peserta')
                            ->numeric()
                            ->suffix(' orang'),

                        TextEntry::make('lokasis.nama_lokasi')
                            ->label('Lokasi Outbound Pilihan')
                            ->badge()
                            ->color('info')
                            ->placeholder('-'),

                        TextEntry::make('tanggal_mulai')
                            ->label('Rencana Tanggal Mulai')
                            ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y') : '-')
                            ->placeholder('-'),

                        TextEntry::make('tanggal_selesai')
                            ->label('Rencana Tanggal Selesai')
                            ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y') : '-')
                            ->placeholder('-'),

                        TextEntry::make('created_at')
                            ->label('Tanggal Permintaan Masuk')
                            ->dateTime('d F Y, H:i'),

                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d F Y, H:i'),
                    ]),

                Section::make('Keterangan Status')
                    ->schema([
                        TextEntry::make('status_description')
                            ->label('Penjelasan Status')
                            ->state(fn (PermintaanOutbound $record): string => $record->status?->getDescription() ?? '-'),
                    ]),

                Section::make('Riwayat Aktivitas')
                    ->schema([
                        ViewEntry::make('riwayat_aktivitas_feed')
                            ->hiddenLabel()
                            ->view('filament.infolists.riwayat-aktivitas-feed'),
                    ]),
            ]);
    }
}
