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
        Schema::table('additional_donations', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->string('amount_list')->nullable()->after('additional_information');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('additional_donations', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('amount_list');
        });
    }
};
