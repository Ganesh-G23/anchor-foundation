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
        Schema::table('blog_catgeories', function (Blueprint $table) {
            $table->integer('show_on_home')->after('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_catgeories', function (Blueprint $table) {
            $table->dropColumn('show_on_home')->after('status')->nullable();
        });
    }
};
