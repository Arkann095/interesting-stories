<?php

namespace Database\Seeders;

use App\Models\Story;
use App\Models\Tag;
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
        $this->call(UserSeeder::class);

        User::factory(30)->create();
        Tag::factory(10)->create();
        Story::factory(30)->create();

    }
}
