<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            strlen($password) < 8
        ) {
            throw new \RuntimeException(
                'Please configure a valid admin email and password.'
            );
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name'     => config('admin.name'),
                'password' => Hash::make($password),
            ]
        );
    }
}
