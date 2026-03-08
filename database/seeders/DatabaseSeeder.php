<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::where('email', 'admin@admin.com')->exists()) {
            return;
        }

        $plainKey = Str::random(32);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'plain_key' => $plainKey,
        ]);

        $this->command->info("Admin user created! Email: admin@admin.com | Password: password | Plain Key: {$plainKey}");
    }
}
