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
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('payment_gateway_charges', 10, 2)->default(0)->after('raised_amount')->nullable();
        });

        Schema::table('our_initiatives', function (Blueprint $table) {
            $table->decimal('payment_gateway_charges', 10, 2)->default(0)->after('raised_amount')->nullable();
        });

        Schema::table('additional_donations', function (Blueprint $table) {
            $table->decimal('payment_gateway_charges', 10, 2)->default(0)->after('raised_amount')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('payment_gateway_charges');
        });

        Schema::table('our_initiatives', function (Blueprint $table) {
            $table->dropColumn('payment_gateway_charges');
        });

        Schema::table('additional_donations', function (Blueprint $table) {
            $table->dropColumn('payment_gateway_charges');
        });
    }
};
