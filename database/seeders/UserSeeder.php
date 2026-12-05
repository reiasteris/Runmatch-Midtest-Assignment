<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Development accounts. Change these passwords for anything other than local testing.
        // forceFill() is needed because "role" is not mass-assignable.
        User::firstOrNew(['email' => 'admin@runmatch.test'])
            ->forceFill(['name' => 'Admin RunMatch', 'password' => 'password', 'role' => 'admin'])
            ->save();

        User::firstOrNew(['email' => 'user@runmatch.test'])
            ->forceFill(['name' => 'Demo User', 'password' => 'password', 'role' => 'user'])
            ->save();
    }
}
