<?php

namespace App\Filament\Resources\Lokasis;

use App\Filament\Resources\Lokasis\Pages\ManageLokasis;
use App\Models\Lokasi;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LokasiResource extends Resource
{
    protected static ?string $model = Lokasi::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $navigationLabel = 'Lokasi';

    protected static ?string $modelLabel = 'Lokasi';

    protected static ?string $pluralModelLabel = 'Lokasi';

    protected static ?string $slug = 'lokasi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_lokasi')
                    ->label('Nama Lokasi')
                    ->placeholder('Contoh: Malang')
                    ->required()
                    ->maxLength(255)
                    ->unique(table: Lokasi::class, column: 'nama_lokasi', ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'Nama lokasi wajib diisi.',
                        'max' => 'Nama lokasi maksimal 255 karakter.',
                        'unique' => 'Nama lokasi ini sudah terdaftar.',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('nama_lokasi', 'asc')
            ->searchPlaceholder('Cari nama lokasi...')
            ->columns([
                TextColumn::make('nomor')
                    ->label('Nomor')
                    ->rowIndex()
                    ->alignCenter(),

                TextColumn::make('nama_lokasi')
                    ->label('Nama Lokasi')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('permintaan_outbounds_count')
                    ->label('Jumlah Permintaan')
                    ->counts('permintaanOutbounds')
                    ->numeric()
                    ->suffix(' permintaan')
                    ->sortable()
                    ->alignEnd(),

                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make()
                    ->label('Ubah')
                    ->modalHeading('Ubah Lokasi Outbound')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle('Lokasi berhasil diperbarui'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modalHeading('Hapus Lokasi Outbound')
                    ->modalDescription(function (Lokasi $record): string {
                        $count = $record->permintaanOutbounds()->count();

                        if ($count > 0) {
                            return "Lokasi \"{$record->nama_lokasi}\" digunakan pada {$count} permintaan outbound. Menghapus lokasi akan melepas lokasi ini dari permintaan tersebut dan menghapusnya dari pilihan formulir pendaftaran.";
                        }

                        return "Apakah Anda yakin ingin menghapus lokasi \"{$record->nama_lokasi}\"? Lokasi ini juga tidak akan muncul lagi di formulir pendaftaran.";
                    })
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle('Lokasi berhasil dihapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih')
                        ->modalHeading('Hapus Lokasi Terpilih')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->modalCancelActionLabel('Batal')
                        ->successNotificationTitle('Lokasi terpilih berhasil dihapus'),
                ]),
            ])
            ->emptyStateHeading('Belum ada lokasi outbound')
            ->emptyStateDescription('Tambahkan lokasi outbound agar tampil di formulir pendaftaran BeAD Outbound.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLokasis::route('/'),
        ];
    }
}
