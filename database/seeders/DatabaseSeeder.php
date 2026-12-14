<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Admin Galeri',
            'email' => 'admin@sekolah.test',
            'password' => 'password',
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Impor dokumentasi resmi (butuh koneksi internet ke smkdwiguna.sch.id).
        $this->call(DwigunaContentSeeder::class);
    }
}
