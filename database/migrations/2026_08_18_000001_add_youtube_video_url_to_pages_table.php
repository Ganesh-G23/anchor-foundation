<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'youtube_video_url')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->string('youtube_video_url')->nullable()->after('video');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pages', 'youtube_video_url')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->dropColumn('youtube_video_url');
            });
        }
    }
};
