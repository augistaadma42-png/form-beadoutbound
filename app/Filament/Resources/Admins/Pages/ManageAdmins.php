<?php

namespace App\Filament\Resources\Admins\Pages;

use App\Filament\Resources\Admins\AdminResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageAdmins extends ManageRecords
{
    protected static string $resource = AdminResource::class;

    protected static ?string $title = 'Manajemen Admin';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Admin')
                ->icon(Heroicon::OutlinedPlus)
                ->modalHeading('Tambah Akun Admin Baru')
                ->modalSubmitActionLabel('Simpan Admin')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->using(function (array $data): User {
                    $user = User::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'password' => $data['password'],
                    ]);

                    $user->forceFill([
                        'is_admin' => true,
                    ])->save();

                    return $user;
                })
                ->successNotificationTitle('Akun admin baru berhasil ditambahkan'),
        ];
    }
}
