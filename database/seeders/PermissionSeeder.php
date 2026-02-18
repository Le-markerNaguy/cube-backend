<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $permissions = [

            // Gestion utilisateurs
            'create admins',
            'view admins',
            'edit admins',
            'delete admins',

            // Gestion plats
            'create plats',
            'edit plats',
            'delete plats',
            'view plats',

            // Gestion commandes
            'view commandes',
            'update commande status',
            'view commande status',
            'update commande status to prepared',
            'update commande status to delivered',
            'cancel commande',

            // Paiement
            'validate paiement',

            // Dashboard
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Attribution aux rôles

        $superadmin = Role::findByName('superadmin');
        $superadmin->givePermissionTo(Permission::all());

        $manager = Role::findByName('manager');
        $manager->givePermissionTo([
            'create plats',
            'edit plats',
            'delete plats',
            'view plats',
            'view commandes',
            'update commande status',
            'view commande status',
            'update commande status to prepared',
            'update commande status to delivered',
            'cancel commande',
            'view dashboard',
            
        ]);

        $caissier = Role::findByName('caissier');
        $caissier->givePermissionTo([
            'view commandes',
            'validate paiement',
            'view commande status',
            'update commande status to delivered',
        ]);

        $cuisinier = Role::findByName('cuisinier');
        $cuisinier->givePermissionTo([
            'view commandes',
            'update commande status',
            'view commande status',
            'update commande status to prepared',
        ]);

        $client = Role::findByName('client');
        // Pas de permissions back-office  
    }
}
