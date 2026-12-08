<?php

namespace App\Policies;

use App\Models\Brief;
use App\Models\User;
use App\Support\GuestToken;

class BriefPolicy
{
    public function update(?User $user, Brief $brief): bool
    {
        if ($user?->isStaff()) {
            return true;
        }
        if ($brief->user_id && $user && $brief->user_id === $user->id) {
            return true;
        }
        $token = GuestToken::peek();

        return $token !== null && $brief->guest_token !== null && hash_equals($brief->guest_token, $token);
    }

    public function view(?User $user, Brief $brief): bool
    {
        return $this->update($user, $brief);
    }
}
