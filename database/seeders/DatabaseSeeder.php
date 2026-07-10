<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat 10 data User (Langkah 12 modul)
        \App\Models\User::factory(10)->create();

        // 2. Membuat 10 data Book (Langkah 12 modul)
        \App\Models\Book::factory(10)->create();

        // 3. Membuat 10 data UserProfile (Langkah 12 modul)
        \App\Models\UserProfile::factory(10)->create();

        // 4. TAMBAHKAN INI: Membuat 10 data Peminjaman (Langkah 12 modul)
        \App\Models\Borrowing::factory(10)->create();
    }
}
