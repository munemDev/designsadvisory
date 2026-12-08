<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class Nav
{
    private static ?Collection $services = null;

    public static function services(): Collection
    {
        if (self::$services !== null) {
            return self::$services;
        }
        try {
            return self::$services = Schema::hasTable('services') ? Service::active()->where('show_in_nav', true)->get() : collect();
        } catch (Throwable) {
            return self::$services = collect();
        }
    }
}
