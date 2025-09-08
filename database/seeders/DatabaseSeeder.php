<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les rôles de base
        $adminRole = Role::create(['name' => 'admin', 'description' => 'Administrateur global']);
        $respRole = Role::create(['name' => 'responsable', 'description' => 'Responsable pédagogique']);
        $formateurRole = Role::create(['name' => 'formateur', 'description' => 'Formateur encadrant']);
        $apprenantRole = Role::create(['name' => 'apprenant', 'description' => 'Apprenant participant']);

        // Créer les utilisateurs de base
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $adminRole->id,
            'status' => 'actif',
        ]);

        User::create([
            'name' => 'Responsable Pédagogique',
            'email' => 'responsable@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $respRole->id,
            'status' => 'actif',
        ]);

        User::create([
            'name' => 'Formateur',
            'email' => 'formateur@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $formateurRole->id,
            'status' => 'actif',
        ]);

        User::create([
            'name' => 'Apprenant',
            'email' => 'apprenant@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $apprenantRole->id,
            'status' => 'actif',
        ]);
    }
}
