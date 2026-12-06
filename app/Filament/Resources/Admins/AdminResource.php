<?php

namespace App\Filament\Resources\Admins;

use App\Filament\Resources\Admins\Pages\ManageAdmins;
use App\Models\User;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Manajemen Admin';

    protected static ?string $modelLabel = 'Admin';

    protected static ?string $pluralModelLabel = 'Manajemen Admin';

    protected static ?string $slug = 'manajemen-admin';

    protected static ?int $navigationSort = 5;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_admin', true);
    }

    protected static function isCurrentUserAdmin(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && (bool) $user->is_admin;
    }

    public static function canViewAny(): bool
    {
        return static::isCurrentUserAdmin();
    }

    public static function canCreate(): bool
    {
        return static::isCurrentUserAdmin();
    }

    public static function canEdit(Model $record): bool
    {
        return static::isCurrentUserAdmin()
            && $record instanceof User
            && (bool) $record->is_admin;
    }

    public static function canDelete(Model $record): bool
    {
        if (! static::isCurrentUserAdmin() || ! $record instanceof User || ! $record->is_admin) {
            return false;
        }

        $currentUser = Filament::auth()->user();

        if ($currentUser instanceof User && $currentUser->getKey() === $record->getKey()) {
            return false;
        }

        return User::query()->where('is_admin', true)->count() > 1;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->placeholder('Masukkan nama lengkap admin')
                    ->required()
                    ->maxLength(255)
                    ->validationMessages([
                        'required' => 'Nama lengkap wajib diisi.',
                        'max' => 'Nama lengkap maksimal 255 karakter.',
                    ]),

                TextInput::make('email')
                    ->label('Alamat Email')
                    ->placeholder('contoh@beadoutbound.com')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(table: User::class, column: 'email', ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'Alamat email wajib diisi.',
                        'email' => 'Format alamat email tidak valid.',
                        'max' => 'Alamat email maksimal 255 karakter.',
                        'unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
                    ]),

                TextInput::make('password')
                    ->label(fn (string $operation): string => $operation === 'edit' ? 'Password Baru (Opsional)' : 'Password')
                    ->placeholder(fn (string $operation): string => $operation === 'edit' ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 8 karakter')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->rule(Password::min(8))
                    ->same('password_confirmation')
                    ->autocomplete('new-password')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->validationMessages([
                        'required' => 'Password wajib diisi.',
                        'min' => 'Password minimal 8 karakter.',
                        'same' => 'Konfirmasi password tidak cocok.',
                    ]),

                TextInput::make('password_confirmation')
                    ->label('Konfirmasi Password')
                    ->placeholder('Ulangi password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation, Get $get): bool => $operation === 'create' || filled($get('password')))
                    ->autocomplete('new-password')
                    ->dehydrated(false)
                    ->validationMessages([
                        'required' => 'Konfirmasi password wajib diisi.',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->searchPlaceholder('Cari nama atau email admin...')
            ->columns([
                TextColumn::make('nomor')
                    ->label('Nomor')
                    ->rowIndex()
                    ->alignCenter(),

                TextColumn::make('name')
                    ->label('Nama Admin')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('email')
                    ->label('Email Admin')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Email admin disalin'),

                TextColumn::make('created_at')
                    ->label('Tanggal Akun Dibuat')
                    ->formatStateUsing(fn ($state): string => $state ? Carbon::parse($state)->locale('id')->translatedFormat('d M Y, H:i') : '-')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->color('info')
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->modalHeading('Edit Akun Admin')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalCancelActionLabel('Batal')
                    ->after(function (User $record, array $data): void {
                        $currentUser = Filament::auth()->user();

                        if (
                            $currentUser instanceof User
                            && $currentUser->getKey() === $record->getKey()
                            && filled($data['password'] ?? null)
                            && request()->hasSession()
                        ) {
                            request()->session()->put([
                                'password_hash_' . Filament::getAuthGuard() => $record->getAuthPassword(),
                            ]);
                        }
                    })
                    ->successNotificationTitle('Akun admin berhasil diperbarui'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->visible(fn (User $record): bool => static::canDelete($record))
                    ->authorize(fn (User $record): bool => static::canDelete($record))
                    ->modalHeading('Hapus Akun Admin')
                    ->modalDescription(fn (User $record): string => "Apakah Anda yakin ingin menghapus akun admin \"{$record->name}\" ({$record->email})? Akun ini tidak akan dapat lagi mengakses dashboard admin.")
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->using(function (User $record): bool {
                        return DB::transaction(function () use ($record): bool {
                            $currentUser = Filament::auth()->user();

                            if ($currentUser instanceof User && $currentUser->getKey() === $record->getKey()) {
                                Notification::make()
                                    ->title('Tidak dapat menghapus akun sendiri')
                                    ->body('Akun admin yang sedang digunakan untuk login tidak dapat dihapus.')
                                    ->danger()
                                    ->send();

                                return false;
                            }

                            $adminCount = User::query()->where('is_admin', true)->lockForUpdate()->count();

                            if ($adminCount <= 1) {
                                Notification::make()
                                    ->title('Tidak dapat menghapus admin terakhir')
                                    ->body('Minimal harus ada satu akun admin yang tersisa di sistem.')
                                    ->danger()
                                    ->send();

                                return false;
                            }

                            return (bool) $record->delete();
                        });
                    })
                    ->successNotificationTitle('Akun admin berhasil dihapus'),
            ])
            ->emptyStateHeading('Belum ada akun admin')
            ->emptyStateDescription('Tambahkan akun admin baru untuk mengelola dashboard BeAD Outbound.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAdmins::route('/'),
        ];
    }
}
