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
            // Drop the foreign key constraint first
            $table->dropForeign(['research_id']);

            // Drop the unique constraint on research_id
            $table->dropUnique(['research_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscribes', function (Blueprint $table) {
            // Re-add the unique constraint on research_id
            $table->unique(['research_id']);

            // Re-add the foreign key constraint
            $table->foreign('research_id')->references('id')->on('researches')->onDelete('cascade');
        });
    }
};
