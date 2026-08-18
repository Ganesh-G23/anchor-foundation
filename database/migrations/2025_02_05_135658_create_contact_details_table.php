<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('contact_details', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('mobile');
            $table->string('address');
            $table->timestamps();
        });
         DB::table('contact_details')->insert([
            'email' => 'info@connectummah.org',
            'mobile' => '+91 9004992138',
            'address' => 'View On Google Map',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('contact_details');
    }
};
