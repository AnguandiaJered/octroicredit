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
        Schema::create('echeanciers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('credit_id');
            $table->decimal('montant_principal');
            $table->decimal('montant_interet');
            $table->decimal('montant_total');
            $table->enum('status', ['payee', 'impayee'])->default('impayee');
            $table->timestamps();
            $table->foreign('credit_id')->references('id')->on('credits');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('echeanciers');
    }
};
