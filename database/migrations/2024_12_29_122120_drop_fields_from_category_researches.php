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
        Schema::table('category_researches', function (Blueprint $table) {
            // $table->dropColumn('image');
            // $table->dropColumn('rate');
            // $table->dropColumn('count_rating');
            // $table->dropColumn('before_price');
            // $table->dropColumn('after_price');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('category_researches', function (Blueprint $table) {
            //
        });
    }
};
