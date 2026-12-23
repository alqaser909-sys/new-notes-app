<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $missing = max(0, 10 - Tag::count());

        if ($missing > 0) {
            Tag::factory()->count($missing)->create();
        }
    }
}
