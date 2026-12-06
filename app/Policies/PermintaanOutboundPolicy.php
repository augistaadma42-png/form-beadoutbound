<?php

namespace App\Policies;

use App\Enums\StatusPermintaan;
use App\Models\PermintaanOutbound;
use App\Models\User;

class PermintaanOutboundPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function view(User $user, PermintaanOutbound $permintaanOutbound): bool
    {
        return (bool) $user->is_admin;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, PermintaanOutbound $permintaanOutbound): bool
    {
        return (bool) $user->is_admin;
    }

    public function delete(User $user, PermintaanOutbound $permintaanOutbound): bool
    {
        return (bool) $user->is_admin
            && $permintaanOutbound->status === StatusPermintaan::TidakDeal;
    }
}
