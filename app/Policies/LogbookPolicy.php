<?php

namespace App\Policies;

use App\Models\Logbook;
use App\Models\User;

class LogbookPolicy
{
    /**
     * Seluruh anggota dapat menambahkan logbook.
     */
    public function create(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Setiap anggota hanya dapat mengubah logbook miliknya sendiri.
     */
    public function update(User $user, Logbook $logbook): bool
    {
        return $logbook->user_id === $user->id;
    }

    /**
     * Setiap anggota hanya dapat menghapus logbook miliknya sendiri.
     */
    public function delete(User $user, Logbook $logbook): bool
    {
        return $logbook->user_id === $user->id;
    }
}
