<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;  // ← AJOUTEZ CETTE LIGNE
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. D'ABORD créer les rôles
        $roles = [
            'superadmin',
            'manager',
            'caissier',
            'cuisinier',
            'client'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

       
    }
}
