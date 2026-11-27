<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KategoriSeeder::class);

        Admin::firstOrCreate(
            ['email' => 'admin@temubarang.co.id'],
            ['name' => 'Admin', 'password' => '1234567890'],
        );
    }
}