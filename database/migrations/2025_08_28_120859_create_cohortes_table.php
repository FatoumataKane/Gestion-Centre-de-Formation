<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cohortes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom de la cohorte (Promo Avril 2025)
            $table->string('period'); // Période : Avril - Juillet 2025
            $table->text('description')->nullable();
            $table->foreignId('responsable_id')->constrained('users'); // Responsable pédagogique

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cohortes');
    }
};
