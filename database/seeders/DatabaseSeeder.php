<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Administrador',
            'email' => 'admin@apex.test',
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'address' => 'Calle Mayor 12',
            'city' => 'Castellón de la Plana',
            'postal_code' => '12001',
            'phone' => '600 123 456',
        ]);

        $this->call([
            ProductSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
