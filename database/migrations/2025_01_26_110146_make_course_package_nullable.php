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
                  // Ensure columns exist and are nullable
                  $table->unsignedBigInteger('course_id')->nullable()->change();
                  $table->unsignedBigInteger('package_id')->nullable()->change();

                  // Add foreign keys with explicit names
                  $table->foreign('course_id', 'fk_subscribes_course_id')
                        ->references('id')->on('courses')
                        ->onDelete('cascade');

                  $table->foreign('package_id', 'fk_subscribes_package_id')
                        ->references('id')->on('packages')
                        ->onDelete('cascade');

                  // Add unique constraint
                  $table->unique(['course_id', 'package_id'], 'uq_subscribes_course_package');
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
