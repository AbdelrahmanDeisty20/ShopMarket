<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::where('name', 'Admin')->first();

        if ($adminUser) {
            $adminUser->update(['is_admin' => true]);
        } else {
            // أو نعمل يوزر جديد باسم Admin لو مش موجود
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'), // غيرها لباسورد قوي
                'is_admin' => true,
            ]);
        }
    }
}
