<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('impacts', function (Blueprint $table) {
            $table->id();
            $table->integer('donation_type_id')->default(1)->comment('1: causes, 2: initiatives');
            $table->integer('donation_id')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->string('primary_image')->nullable();
            $table->date('publish_date')->nullable();
            $table->text('before_images')->nullable();
            $table->text('after_images')->nullable();
            $table->string('thankyou_video')->nullable();
            $table->string('feedback_video')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->tinyInteger('is_published')->default(0)->comment('0: not published, 1: published');
            $table->tinyInteger('published_by_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('impacts');
    }
};
