<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $userId = DB::table('users')->insertGetId([
            'name' => 'Member Aktif',
            'email' => 'member@kopnus.com',
            'password' => bcrypt('password'),
        ]);

        DB::table('wallets')->insert([
            'user_id' => $userId,
            'balance' => 0,
            'created_at' => now()
        ]);
    }
}
