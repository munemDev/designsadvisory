<?php

namespace App\Policies;

use App\Models\SavedLogoDesign;
use App\Models\User;
use App\Support\GuestToken;

class SavedLogoDesignPolicy
{
    public function view(?User $user, SavedLogoDesign $design): bool
    {
        if ($user?->isStaff()) {
            return true;
        }
        if ($design->user_id) {
            return $user !== null && $user->id === $design->user_id;
        }
        $token = GuestToken::peek();

        return $token !== null && $design->guest_token !== null && hash_equals($design->guest_token, $token);
    }

    public function update(?User $user, SavedLogoDesign $design): bool
    {
        return ($user?->isStaff() ?? false) || ($this->view($user, $design) && $design->status !== 'purchased');
    }

    /** Downloads require: owner + a PAID order containing this design whose package grants the format. */
    public function download(?User $user, SavedLogoDesign $design, string $format): bool
    {
        if (! $this->view($user, $design)) {
            return false;
        }

        return in_array($format, $design->unlockedFormats(), true);
    }
}
