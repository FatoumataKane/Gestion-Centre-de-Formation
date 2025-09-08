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
        Schema::create('ressources', function (Blueprint $table) {
            $table->id();
            $table->string('titre');

            $table->text('description')->nullable();
    $table->enum('type', ['document','video','lien','autre'])->default('document');
    $table->string('fichier')->nullable(); // chemin fichier uploadé
    $table->string('lien')->nullable();    // lien externe (YouTube, Drive, etc.)
    $table->foreignId('module_id')->nullable()->constrained('modules')->onDelete('cascade');
    $table->foreignId('ajoute_par')->constrained('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ressources');
    }
};
