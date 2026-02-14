<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::truncate();
        $users = [
            [
                'username' => 'developer',
            ],
        ];
        $password = 'Test@Password123#';
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        foreach ($users as &$user) {
            $user['password'] = $hashedPassword;
            User::insert($user);
        }
    }
}
