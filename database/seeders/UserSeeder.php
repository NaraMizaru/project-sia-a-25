<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['username' => 'anggia'],
            [
                'name' => 'Anggia',
                'email' => 'anggia@baber.test',
                'password' => Hash::make('password'),
            ]
        );
    }
}
