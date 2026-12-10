<?php

namespace App\Policies;

use App\Models\Presence;
use App\Models\User;

class PresencePolicy
{
    /**
     * Setiap anggota hanya dapat mengubah data presensi miliknya sendiri.
     */
    public function update(User $user, Presence $presence): bool
    {
        return $presence->user_id === $user->id;
    }
}
