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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->integer('initiative_id')->nullable();
            $table->integer('project_category_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->string('sub_title')->nullable();
            $table->longText('description')->nullable();
            $table->text('before_project_images')->nullable();
            $table->text('after_project_images')->nullable();
            $table->string('entity_name')->nullable();
            $table->string('entity_pan_no')->nullable();
            $table->string('entity_registration_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('location')->nullable();
            $table->string('pdf_file')->nullable();
            $table->date('start_date')->nullable();
            $table->string('thankyou_video')->nullable();
            $table->string('feedback_video')->nullable();
            $table->string('project_status')->nullable();
            $table->integer('status')->default(1);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
