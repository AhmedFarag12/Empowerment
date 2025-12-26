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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description');
            $table->longText('will_learn');
            $table->string('image');
            $table->string('free_video');
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->double('hours')->default(0);
            $table->double('before_price')->nullable()->default(0);
            $table->double('after_price')->nullable()->default(0);
            $table->enum('type_language', ['English', 'Arabic'] )->nullable()->default('English');
            $table->enum('type', ['onLine', 'onSite' ,'Zoom'])->nullable()->default('online');
            $table->double('average_rate')->default(0);
            $table->date('date')->nullable();
            $table->date('expire_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
