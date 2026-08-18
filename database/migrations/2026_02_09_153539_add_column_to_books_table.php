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
        Schema::table('books', function (Blueprint $table) {
            $table->tinyInteger('pages_extracted')->default(0)->after('pdf_file');
            $table->tinyInteger('extraction_in_process')->default(0)->after('pages_extracted');
            $table->integer('page_count')->default(0)->after('extraction_in_process');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('pages_extracted');
            $table->dropColumn('extraction_in_process');
            $table->dropColumn('page_count');
        });
    }
};
