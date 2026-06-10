<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('taches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->onDelete('cascade');
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('responsable')->nullable();
            $table->date('date_limite')->nullable();
            $table->enum('statut', ['a_faire', 'en_cours', 'termine'])->default('a_faire');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('taches');
    }
};