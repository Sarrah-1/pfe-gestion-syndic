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
        Schema::create('appartements', function (Blueprint $table) {
            $table->id();
            $table->string('num_appartement');
            $table->string('num_immeuble');
            $table->unsignedBigInteger('coproprietaire_id');
            $table->foreign('coproprietaire_id')->references('id')->on('coproprietaires')->onDelete('cascade');
            $table->string('dernier_mois_paye')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appartements');
    }
};
