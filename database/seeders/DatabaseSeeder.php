<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Widget;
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


        Widget::factory()->create([
            'name' => 'Widget One',
            'code' => 'WID001',
            'price' => 49.90,
            'created_at' => now(),
        ]);

        Widget::factory()->create([
            'name' => 'Widget Two',
            'code' => 'WID002',
            'price' => null,
            'created_at' => now(),
        ]);


        User::factory(10)->create();
        Widget::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
