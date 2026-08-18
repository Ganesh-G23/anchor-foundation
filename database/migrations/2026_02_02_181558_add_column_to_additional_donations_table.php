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
            $table->decimal('raised_amount', 15, 2)->default(0)->after('amount_list');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('additional_donations', function (Blueprint $table) {
            $table->dropColumn('raised_amount');
        });
    }
};
