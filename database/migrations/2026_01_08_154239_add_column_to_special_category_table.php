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
        Schema::table('special_category', function (Blueprint $table) {
            $table->tinyInteger('status')->after('slug')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('special_category', function (Blueprint $table) {
            $table->dropColumn('status')->after('slug')->default(1);
        });
    }
};
