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
        Schema::create('credits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('compte_id');
            $table->decimal('montant_accorde');
            $table->float('taux_interet');
            $table->integer('duree_mois');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->enum('status', ['en_cours', 'solde','en_retard'])->default('en_cours');
            $table->timestamps();
            $table->foreign('client_id')->references('id')->on('clients');
            $table->foreign('compte_id')->references('id')->on('comptes');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credits');
    }
};
