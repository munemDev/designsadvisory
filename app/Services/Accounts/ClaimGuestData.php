<?php

namespace App\Services\Accounts;

use App\Models\Brief;
use App\Models\LogoFavorite;
use App\Models\Order;
use App\Models\SavedLogoDesign;
use App\Models\User;
use App\Support\GuestToken;

/** Moves a guest's drafts to their account after sign-in, and links past orders once the email is verified. */
class ClaimGuestData
{
    public function handle(User $user): void
    {
        if ($token = GuestToken::peek()) {
            SavedLogoDesign::where('guest_token', $token)->whereNull('user_id')->update(['user_id' => $user->id]);
            Brief::where('guest_token', $token)->whereNull('user_id')->update(['user_id' => $user->id]);
            LogoFavorite::where('guest_token', $token)->whereNull('user_id')->update(['user_id' => $user->id]);
        }
        if ($user->hasVerifiedEmail()) {
            // Only a verified owner of the address may see orders placed with it as a guest.
            Order::whereNull('user_id')->where('customer_email', mb_strtolower($user->email))->update(['user_id' => $user->id]);
        }
    }
}
