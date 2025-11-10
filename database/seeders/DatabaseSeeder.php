<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        DB::table('categories')->insert([
            ['category_name' => 'Foods', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Drinks', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Snacks', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Desserts', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Fruits', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Vegetables', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Meat', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Seafood', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
