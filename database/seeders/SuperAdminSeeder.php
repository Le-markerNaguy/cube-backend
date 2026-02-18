<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;  // ← AJOUTEZ CETTE LIGNE

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $superadmin = User::firstOrCreate(
            ['phone' => '000000000'], // ← unique sur phone
            [
                'name' => 'Super Admin',
                'email' => null,
                'password' => Hash::make('Super2026'),
                'is_active' => true,
            ]
        );

        // 3. Assigner le rôle
        $superadmin->assignRole('superadmin');
    }
}
