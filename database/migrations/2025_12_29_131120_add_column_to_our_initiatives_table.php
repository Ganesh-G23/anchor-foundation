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
            $table->string('seo_title')->after('status')->nullable();
            $table->text('seo_description')->after('seo_title')->nullable();
            $table->string('seo_keywords')->after('seo_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('our_initiatives', function (Blueprint $table) {
            $table->dropColumn('seo_title')->after('status')->nullable();
            $table->dropColumn('seo_description')->after('seo_title')->nullable();
            $table->dropColumn('seo_keywords')->after('seo_description')->nullable();
        });
    }
};
