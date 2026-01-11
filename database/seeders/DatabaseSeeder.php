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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'user',
        ]);

        // Create staff user for testing
        User::factory()->staff()->create([
            'name' => 'Staff Wahana',
            'email' => 'staff@wahana.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        // Create admin user
        User::factory()->admin()->create([
            'name' => 'Admin Wahana',
            'email' => 'admin@wahana.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        ]);

        // Call seeders
        $this->call([
            WahanaSeeder::class,
            PengunjungSeeder::class,
            TiketSeeder::class,
            TransaksiSeeder::class,
        ]);
    }
}
