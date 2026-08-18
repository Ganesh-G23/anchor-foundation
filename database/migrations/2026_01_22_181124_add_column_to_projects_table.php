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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('primary_image')->after('thambnail_image')->nullable();
            $table->string('budget')->after('project_status')->nullable();
            $table->decimal('utilized_amount', 10, 2)->after('budget')->nullable();
            $table->decimal('remaining_amount', 10, 2)->after('utilized_amount')->nullable();
            $table->decimal('raised_amount', 10, 2)->after('remaining_amount')->nullable();
            $table->tinyInteger('is_completed')->after('raised_amount')->default(0);
            $table->tinyInteger('is_closed')->after('is_completed')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('primary_image');
            $table->dropColumn('budget');
            $table->dropColumn('utilized_amount');
            $table->dropColumn('remaining_amount');
            $table->dropColumn('raised_amount');
            $table->dropColumn('is_completed');
            $table->dropColumn('is_closed');
        });
    }
};
