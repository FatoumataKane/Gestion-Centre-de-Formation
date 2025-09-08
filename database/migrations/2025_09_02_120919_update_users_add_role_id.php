<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // On supprime l’ancien champ 'role' si jamais il existe
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }

            // On ajoute la clé étrangère vers 'roles'
            $table->foreignId('role_id')
                  ->after('password')
                  ->constrained('roles')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');

            // On remet l’ancien champ si besoin
            $table->enum('role', ['admin', 'responsable', 'formateur', 'apprenant'])->default('apprenant');
        });
    }
};
