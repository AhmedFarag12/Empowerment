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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->enum('status' , ['0' , '1'] )->default(1);   //  1 mean Acitve 0 mean Inactive
            $table->double('average_rate')->default(0);
            $table->integer('count')->default(0);
            $table->double('before_price')->nullable()->default(0);
            $table->double('after_price')->nullable()->default(0);
            $table->date('expire_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
