<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@pwani.ve.ke'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            CountySeeder::class,
            CategorySeeder::class,
            ShieldSeeder::class,
            AttractionSeeder::class,
            AccommodationSeeder::class,
            BusinessSeeder::class,
            EventSeeder::class,
            ArticleSeeder::class,
            InstitutionSeeder::class,
            ServiceSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
