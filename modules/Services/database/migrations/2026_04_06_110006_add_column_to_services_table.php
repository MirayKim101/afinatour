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
        Schema::table('services', function (Blueprint $table) {
            $table->string('title_q')->nullable();
            $table->string('title_w')->nullable();

            $table->text('description_q')->nullable();
            $table->text('description_w')->nullable();
            $table->text('description_e')->nullable();
            $table->text('description_r')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('title_q');
            $table->dropColumn('title_w');
            $table->dropColumn('description_q');
            $table->dropColumn('description_w');
            $table->dropColumn('description_e');
            $table->dropColumn('description_r');
        });
    }
};
