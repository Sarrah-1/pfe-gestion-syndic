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
            // Drop old columns
            $table->foreignId('charge_collect')
                  ->constrained('users')
                  ->onDelete('cascade')
                  ->after('periode');
        });
            
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
         Schema::table('recus', function (Blueprint $table) {
            // Add back removed columns
            $table->decimal('montant', 10, 2);
            $table->string('nom');
            $table->string('prenom');

            $table->foreignId('cotisation_id')->constrained()->onDelete('cascade');

            // Drop added columns
            $table->dropForeign(['appartement_id']);
            $table->dropColumn('appartement_id');
            $table->dropForeign('charge_collect');
            $table->dropColumn('charge_collect');
            $table->dropForeign('versement_id');
            $table->dropColumn('versement_id');
        }); 
    }
};
