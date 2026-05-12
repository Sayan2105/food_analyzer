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
            $table->decimal('price', 8, 2)->after('fiber');
            $table->float('sugar')->after('price');
            $table->string('remark')->after('sugar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            //
            $table->dropColumn(['price', 'sugar', 'remark']);
        });
    }
};
