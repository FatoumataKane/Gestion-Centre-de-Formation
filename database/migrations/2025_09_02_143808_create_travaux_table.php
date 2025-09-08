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
        Schema::create('travaux', function (Blueprint $table) {
            $table->id();
             $table->foreignId('brief_id')->constrained('briefs')->onDelete('cascade');
    $table->foreignId('apprenant_id')->constrained('users')->onDelete('cascade');
    $table->string('fichier')->nullable();
    $table->string('lien')->nullable();
    $table->enum('statut', ['soumis', 'corrigé', 'en attente'])->default('soumis');
    $table->text('commentaire')->nullable();
    $table->integer('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travaux');
    }
};
