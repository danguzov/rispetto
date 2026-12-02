<?php

namespace Database\Seeders;

use App\Enums\KasaRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class KasaKitchenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => env('KASA_KITCHEN_EMAIL', 'kuhinja@rispetto.rs')],
            [
                'name' => env('KASA_KITCHEN_NAME', 'Kuhinja'),
                'password' => env('KASA_KITCHEN_PASSWORD', 'password'),
                'email_verified_at' => now(),
                'kasa_role' => KasaRole::Kitchen,
            ],
        );
    }
}
