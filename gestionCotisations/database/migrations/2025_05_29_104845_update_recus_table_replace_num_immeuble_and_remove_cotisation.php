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
        //

         Schema::table('recus', function (Blueprint $table) {
            // Drop the old column
            $table->dropColumn('num_immeuble');

            // Add new foreign key column referencing appartements table
            $table->foreignId('appartement_id')->constrained()->onDelete('cascade');

            // Drop the foreign key and column for cotisation
            $table->dropForeign(['cotisation_id']);
            $table->dropColumn('cotisation_id');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
         Schema::table('recus', function (Blueprint $table) {
            // Reverse the changes
            $table->string('num_immeuble');

            $table->dropForeign(['appartement_id']);
            $table->dropColumn('appartement_id');

            $table->foreignId('cotisation_id')->constrained()->onDelete('cascade');
        });
    }
};
