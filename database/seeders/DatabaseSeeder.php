<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LogoEngineSeeder::class,
            CatalogSeeder::class,
            ContentSeeder::class,
            BriefStepSeeder::class,
        ]);

        // First administrator. Credentials come from .env; a random password is generated and printed otherwise.
        $email = env('ADMIN_EMAIL', 'admin@designsadvisory.test');
        if (! User::where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(16);
            $admin = User::create(['name' => 'Administrator', 'email' => $email, 'password' => Hash::make($password)]);
            $admin->forceFill(['role' => 'admin', 'email_verified_at' => now()])->save();
            if (! env('ADMIN_PASSWORD')) {
                $this->command?->warn("Admin created: {$email} / {$password} — change it after first login.");
            }
        }

        // Clearly labelled development placeholders (portfolio artwork, sample testimonials). Never in production.
        if (! app()->isProduction()) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
