<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PermintaanOutbounds\PermintaanOutboundResource;
use App\Models\PermintaanOutbound;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestPermintaanTable extends TableWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PermintaanOutbound::query()
                    ->with('lokasis')
                    ->latest()
                    ->limit(5)
            )
            ->heading('Permintaan Masuk Terbaru')
            ->description('Menampilkan 5 permintaan outbound terbaru yang masuk ke sistem.')
            ->headerActions([
                Action::make('lihatSemua')
                    ->label('Lihat Semua Permintaan')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->color('primary')
                    ->url(PermintaanOutboundResource::getUrl('index')),
            ])
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama')
                    ->weight('semibold')
                    ->extraAttributes([
                        'style' => 'color: #12376E !important;',
                    ]),

                TextColumn::make('perusahaan')
                    ->label('Nama Perusahaan'),

                TextColumn::make('lokasis.nama_lokasi')
                    ->label('Lokasi Outbound')
                    ->badge()
                    ->color('pink')
                    ->placeholder('-'),

                TextColumn::make('tanggal_mulai')
                    ->label('Rencana Tanggal Mulai')
                    ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y') : '-')
                    ->placeholder('-'),

                TextColumn::make('tanggal_selesai')
                    ->label('Rencana Tanggal Selesai')
                    ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y') : '-')
                    ->placeholder('-'),

                TextColumn::make('jumlah_peserta')
                    ->label('Jumlah Peserta')
                    ->numeric()
                    ->suffix(' orang')
                    ->alignEnd(),

                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')
                    ->dateTime('d M Y, H:i'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])
            ->paginated(false)
            ->emptyStateHeading('Belum ada permintaan masuk')
            ->emptyStateDescription('Permintaan outbound baru yang dikirim melalui formulir akan tampil di sini.');
    }
}
