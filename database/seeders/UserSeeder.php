<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            [
                'email'             => 'admin@cstsapp.com'
            ],
            [
                'name'              => 'csts app',
                'user_type'         => 'admin',
                'email_verified_at' => Carbon::now(),
                'password'          => Hash::make(12345678),
            ]
        );
        $admin->syncRoles(['admin']);

        $user = User::firstOrCreate(
            [
                'email'                => 'user@cstsapp.com'
            ],
            [
                'name'              => 'user app',
                'user_type'         => 'user',
                'email_verified_at' => Carbon::now(),
                'password'          => Hash::make(12345678),
            ]
        );
        $user->syncRoles(['user']);
    }
}
