<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use LogicException;

/**
 * @property-read Schema $profileForm
 * @property-read Schema $passwordForm
 */
class Pengaturan extends Page
{
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static ?string $title = 'Pengaturan Akun Admin';

    protected static ?string $slug = 'pengaturan';

    protected static ?int $navigationSort = 6;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $profileData = [];

    /**
     * @var array<string, mixed> | null
     */
    public ?array $passwordData = [];

    public function mount(): void
    {
        $user = $this->getAdminUser();

        $this->profileForm->fill([
            'name' => $user->getAttribute('name'),
        ]);

        $this->passwordForm->fill();
    }

    protected function getAdminUser(): Authenticatable & Model
    {
        $user = Filament::auth()->user();

        if (! $user instanceof Model) {
            throw new LogicException('Pengguna terautentikasi harus berupa Eloquent model.');
        }

        return $user;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('logout')
                ->label('Keluar')
                ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Keluar dari Dashboard Admin')
                ->modalDescription('Apakah Anda yakin ingin keluar dari sesi admin saat ini?')
                ->modalSubmitActionLabel('Ya, Keluar')
                ->modalCancelActionLabel('Batal')
                ->action(fn () => $this->logout()),
        ];
    }

    public function profileForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('profileData')
            ->components([
                Section::make('Profil Admin')
                    ->description('Informasi akun administrator yang sedang masuk dan pembaruan nama tampilan.')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('email_display')
                            ->label('Alamat Email')
                            ->state(fn (): string => (string) $this->getAdminUser()->getAttribute('email')),

                        TextEntry::make('role_display')
                            ->label('Hak Akses')
                            ->badge()
                            ->color('primary')
                            ->state('Administrator'),

                        TextInput::make('name')
                            ->label('Nama Admin')
                            ->placeholder('Masukkan nama admin')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->validationMessages([
                                'required' => 'Nama admin wajib diisi.',
                                'max' => 'Nama admin maksimal 255 karakter.',
                            ]),
                    ]),
            ]);
    }

    public function passwordForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('passwordData')
            ->components([
                Section::make('Ubah Kata Sandi')
                    ->description('Pastikan kata sandi baru minimal 8 karakter dan mudah Anda ingat namun aman.')
                    ->columns(1)
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Kata Sandi Saat Ini')
                            ->password()
                            ->revealable()
                            ->required()
                            ->currentPassword(guard: Filament::getAuthGuard())
                            ->autocomplete('current-password')
                            ->validationMessages([
                                'required' => 'Kata sandi saat ini wajib diisi.',
                                'current_password' => 'Kata sandi saat ini tidak sesuai.',
                            ]),

                        TextInput::make('new_password')
                            ->label('Kata Sandi Baru')
                            ->password()
                            ->revealable()
                            ->required()
                            ->rule(Password::min(8))
                            ->same('new_password_confirmation')
                            ->autocomplete('new-password')
                            ->validationMessages([
                                'required' => 'Kata sandi baru wajib diisi.',
                                'min' => 'Kata sandi baru minimal 8 karakter.',
                                'same' => 'Konfirmasi kata sandi baru tidak cocok.',
                            ]),

                        TextInput::make('new_password_confirmation')
                            ->label('Konfirmasi Kata Sandi Baru')
                            ->password()
                            ->revealable()
                            ->required()
                            ->autocomplete('new-password')
                            ->validationMessages([
                                'required' => 'Konfirmasi kata sandi baru wajib diisi.',
                            ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('profileForm')])
                    ->id('profile-form')
                    ->livewireSubmitHandler('updateName')
                    ->footer([
                        Actions::make([
                            Action::make('saveProfile')
                                ->label('Simpan Nama')
                                ->submit('updateName')
                                ->color('primary'),
                        ]),
                    ]),

                Form::make([EmbeddedSchema::make('passwordForm')])
                    ->id('password-form')
                    ->livewireSubmitHandler('updatePassword')
                    ->footer([
                        Actions::make([
                            Action::make('savePassword')
                                ->label('Perbarui Kata Sandi')
                                ->submit('updatePassword')
                                ->color('primary'),
                        ]),
                    ]),

                Section::make('Sesi Akun')
                    ->description('Keluar dari panel admin BeAD Outbound jika Anda telah selesai mengelola data.')
                    ->schema([
                        Actions::make([
                            Action::make('logoutSection')
                                ->label('Keluar dari Akun (Logout)')
                                ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Keluar dari Dashboard Admin')
                                ->modalDescription('Apakah Anda yakin ingin mengakhiri sesi admin saat ini?')
                                ->modalSubmitActionLabel('Ya, Keluar')
                                ->modalCancelActionLabel('Batal')
                                ->action(fn () => $this->logout()),
                        ]),
                    ]),
            ]);
    }

    public function updateName(): void
    {
        $data = $this->profileForm->getState();

        $user = $this->getAdminUser();
        $user->update([
            'name' => $data['name'],
        ]);

        Notification::make()
            ->title('Profil admin berhasil diperbarui')
            ->body('Nama admin telah disimpan.')
            ->success()
            ->send();
    }

    public function updatePassword(): void
    {
        $data = $this->passwordForm->getState();

        $user = $this->getAdminUser();
        $hashedPassword = Hash::make($data['new_password']);

        $user->forceFill([
            'password' => $hashedPassword,
        ])->save();

        if (request()->hasSession()) {
            request()->session()->put([
                'password_hash_' . Filament::getAuthGuard() => $hashedPassword,
            ]);
        }

        $this->passwordForm->fill();

        Notification::make()
            ->title('Kata sandi berhasil diperbarui')
            ->body('Kata sandi akun admin Anda telah diganti.')
            ->success()
            ->send();
    }

    public function logout(): void
    {
        Filament::auth()->logout();

        if (request()->hasSession()) {
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        $this->redirect(Filament::getLoginUrl());
    }
}
