<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin() || $pesanan->user_id === $user->id;
    }

    public function confirm(User $user, Pesanan $pesanan): bool
    {
        return $pesanan->user_id === $user->id;
    }

    public function viewProof(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin() || $pesanan->user_id === $user->id;
    }
}
