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
        Schema::create('garanties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demande_id');
            $table->enum('type_garantie', ['maison', 'terrain','caution'])->default('caution');
            $table->decimal('valeur_estimee');
            $table->string('description');
            $table->timestamps();
            $table->foreign('demande_id')->references('id')->on('demande_credits');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garanties');
    }
};
