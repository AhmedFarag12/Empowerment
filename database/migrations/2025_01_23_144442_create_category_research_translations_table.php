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
        Schema::create('category_research_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_research_id');
            $table->foreign('category_research_id')->references('id')->on('category_researches')->onDelete('cascade');
            $table->string('locale')->index();
            $table->string('title');
            $table->longText('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_research_translations');
    }
};
