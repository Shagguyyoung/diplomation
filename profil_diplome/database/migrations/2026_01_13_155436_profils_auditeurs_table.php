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
        Schema::create('profils_auditeurs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('nom');
            $table->string('prenom');
            $table->string('identifiant')->unique();
            $table->string('telephone')->nullable();

            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('pays_naissance')->nullable();

            $table->enum('genre', ['M','F','Autre'])->nullable();

            $table->string('ville_residence')->nullable();
            $table->string('pays_residence')->nullable();

            $table->string('poste_occupe')->nullable();
            $table->string('employeur')->nullable();

            $table->string('promotion'); // data / finance / logistique
            $table->string('filiere');

            $table->enum('status', ['en_attente','valide','rejete'])
                  ->default('en_attente');

            $table->string('photo_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profils_auditeurs');
    }
};
