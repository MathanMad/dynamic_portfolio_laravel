<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $user = User::where('email', 'mathanmaddy108@gmail.com')->first();
        
        if (!$user) {
            User::create([
                'email' => 'mathanmaddy108@gmail.com',
                'name' => 'Mathan kumar',
                'password' => Hash::make('Maddy@123'),
                'pin' => Hash::make('2327'),
            ]);
        }
    }
}
