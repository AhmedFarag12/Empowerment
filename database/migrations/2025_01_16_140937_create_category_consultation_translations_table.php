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
        Schema::create('category_consultation_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_consultation_id');
            $table->foreign('category_consultation_id', 'cat_cons_trans_fk')
                  ->references('id')
                  ->on('category_consultations')
                  ->onDelete('cascade');
            $table->string('locale')->index();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_consultation_translations');
    }
};
