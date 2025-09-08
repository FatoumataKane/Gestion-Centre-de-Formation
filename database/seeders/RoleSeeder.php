<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Role::insert([
            ['name' => 'admin', 'description' => 'Administrateur global'],
            ['name' => 'responsable', 'description' => 'Responsable pédagogique'],
            ['name' => 'formateur', 'description' => 'Formateur encadrant'],
            ['name' => 'apprenant', 'description' => 'Apprenant participant'],
        ]);
    }
}
