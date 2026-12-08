<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isStaff()
            || $order->user_id === $user->id
            || ($order->designer_id !== null && $user->designer?->id === $order->designer_id);
    }

    public function download(User $user, Order $order): bool
    {
        return ($order->user_id === $user->id && $order->isPaid()) || $user->isStaff();
    }
}
