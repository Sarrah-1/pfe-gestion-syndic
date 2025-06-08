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
         Schema::table('immeubles', function (Blueprint $table) {
            if (!Schema::hasColumn('immeubles', 'name')) {
                $table->string('name')->after('id'); // Adjust 'after' as needed
            }

            if (!Schema::hasColumn('immeubles', 'adresse')) {
                $table->string('adresse')->after('name'); // Adjust as needed
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
