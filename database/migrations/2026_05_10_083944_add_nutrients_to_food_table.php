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
        Schema::table('foods', function (Blueprint $table) {
            //
            $table->float('protien')->after('calories');
            $table->float('carbs')->after('protien');
            $table->float('fats');
            $table->float('fiber');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            //
            $table->dropColumn(['protein', 'carbs', 'fats', 'fiber']);
        });
    }
};
