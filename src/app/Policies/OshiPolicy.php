<?php

namespace App\Policies;

use App\Models\Oshi;
use App\Models\User;

class OshiPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Oshi $oshi): bool
    {
        return $user->id === $oshi->user_id;   // 自分の推しか？
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Oshi $oshi): bool
    {
        return $user->id === $oshi->user_id;
    }
}
