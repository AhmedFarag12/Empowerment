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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('category_consultation_id');
            $table->foreign('category_consultation_id', 'cat_cons_fk')
                ->references('id')
                ->on('category_consultations')
                ->onDelete('cascade');
            $table->string('image')->nullable();
            $table->time('time');
            $table->date('date');
            $table->double('price')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
