<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\ProductSeeder;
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
        // المنتجات الأساسية لمتجر E-commerce (بدون حاجة لتسجيل مستخدمين).
        $this->call([
            ProductSeeder::class,
        ]);
    }
}
