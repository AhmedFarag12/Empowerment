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
        Schema::create('researches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_research_id')->constrained('category_researches')->cascadeOnDelete();
            $table->string('image');
            $table->double('rate')->default(0);
            $table->integer('count_rating')->default(0);
            $table->double('before_price')->nullable()->default(0);
            $table->double('after_price')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('researches');
    }
};
