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
        Schema::table('banners', function (Blueprint $table) {
            $table->unsignedBigInteger('banner_type_id')->after('id')->nullable();
            $table->tinyInteger('show_button')->default(0)->after('alt_text');
            $table->string('label')->nullable()->after('show_button');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn('banner_type_id');
            $table->dropColumn('show_button');
            $table->dropColumn('label');
        });
    }
};
