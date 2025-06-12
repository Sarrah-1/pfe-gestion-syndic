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
        
        Schema::table('appartements', function (Blueprint $table) {
            // Rename the column first
            if (Schema::hasColumn('appartements', 'num_immeuble')) {
                $table->renameColumn('num_immeuble', 'immeuble_id');
            }
        });

        Schema::table('appartements', function (Blueprint $table) {
            // Ensure the new column is unsigned big int and create the foreign key
            $table->unsignedBigInteger('immeuble_id')->change();
            $table->foreign('immeuble_id')->references('id')->on('immeubles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('appartements', function (Blueprint $table) {
            // Drop the foreign key first
            $table->dropForeign(['immeuble_id']);

            // Rename column back
            $table->renameColumn('immeuble_id', 'num_immeuble');
        });
    }
};
