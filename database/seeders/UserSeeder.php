<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {

    public function run(): void
    {

        User::create([
            'name'=>'Админ',
            'email'=>'admin@test.com',
            'password'=>Hash::make('password'),
            'is_moderator'=>true
        ]);

    }
}

// Создаю админа через сидер. Остальные юзеры буду сгенерированы фабрикой