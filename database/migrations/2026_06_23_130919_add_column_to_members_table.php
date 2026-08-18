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
        Schema::table('members', function (Blueprint $table) {
            $table->string('email')->nullable()->after('designation');
            $table->string('phone')->nullable()->after('email');
            $table->text('instagram_url')->nullable()->after('phone');
            $table->text('linkedin_url')->nullable()->after('instagram_url');
            $table->text('facebook_url')->nullable()->after('linkedin_url');
            $table->text('twitter_url')->nullable()->after('facebook_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->dropColumn('phone');
            $table->dropColumn('instagram_url');
            $table->dropColumn('linkedin_url');
            $table->dropColumn('facebook_url');
            $table->dropColumn('twitter_url');
        });
    }
};
