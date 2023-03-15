<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\BillingInfoUser;
use Illuminate\Database\Seeder;
use Database\Factories\BillInfoUserFactory;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // \Database\Seeders\UserSeeder::class,
            // \Database\Seeders\ApartmentSeeder::class,
            // \Database\Seeders\ApartmentUserSeeder::class,
            // \Database\Seeders\RolesSeeder::class,
            // \Database\Seeders\VatSeeder::class,
            // \Database\Seeders\WithholdingSeeder::class,
        ]);
        // foreach(\App\Models\User::all() as $user)
        // {
        //     BillingInfoUser::factory()->for($user)->create();
        // }

        
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
