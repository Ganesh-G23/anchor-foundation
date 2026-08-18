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
        Schema::table('our_initiatives', function (Blueprint $table) {
            $table->decimal('raised_amount', 10, 2)->default(0)->after('long_description');
            $table->decimal('utilized_amount', 10, 2)->default(0)->after('raised_amount');
            $table->decimal('remaining_amount', 10, 2)->default(0)->after('utilized_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('our_initiatives', function (Blueprint $table) {
            $table->dropColumn('raised_amount');
            $table->dropColumn('utilized_amount');
            $table->dropColumn('remaining_amount');
        });
    }
};
