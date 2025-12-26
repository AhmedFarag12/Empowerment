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
            $table->unsignedBigInteger('consultation_time_id')->nullable()->after('type');
            $table->unsignedBigInteger('consultation_date_id')->nullable()->after('consultation_time_id');

            $table->foreign('consultation_time_id')
                ->references('id')
                ->on('consultation_times')
                ->onDelete('set null');

            $table->foreign('consultation_date_id')
                ->references('id')
                ->on('consultation_dates')
                ->onDelete('set null');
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
