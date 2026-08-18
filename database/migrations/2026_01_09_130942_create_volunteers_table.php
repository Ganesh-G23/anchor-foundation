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
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('designation');
            $table->string('image');
            $table->string('phone');
            $table->string('email');
            $table->string('address');
            $table->longText('description1')->nullable();
            $table->longText('education')->nullable();
            $table->date('dob');
            $table->Text('skill_desc')->nullable();
            $table->Text('skills')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('share_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('google_url')->nullable();
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('volunteers');
    }
};
