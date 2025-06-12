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
        Schema::table('recus', function (Blueprint $table) {
            $table->boolean('valider')->default(false)->after('periode'); // Replace 'last_column_name' with the actual last column if needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recus', function (Blueprint $table) {
            $table->dropColumn('valider');
        });
    }
};
