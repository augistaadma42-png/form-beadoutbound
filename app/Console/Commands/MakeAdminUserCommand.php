<?php

namespace App\Console\Commands;

use Filament\Commands\MakeUserCommand;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'make:filament-user', aliases: [
    'filament:make-user',
    'filament:user',
])]
class MakeAdminUserCommand extends MakeUserCommand
{
    protected $description = 'Create a new admin user for the BeAD Outbound Filament panel';

    protected function createUser(): Model & Authenticatable
    {
        /** @var Model & Authenticatable $user */
        $user = parent::createUser();

        $user->forceFill([
            'is_admin' => true,
        ])->save();

        return $user;
    }
}
