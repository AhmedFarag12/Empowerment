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
        Schema::table('subscribes', function (Blueprint $table) {
            $table->unsignedBigInteger('consultation_id')->after('research_id')->nullable();
            $table->foreign('consultation_id')->references('id')->on('consultations')->onDelete('cascade');
            $table->unique(['consultation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscribes', function (Blueprint $table) {
            //
        });
    }
};
