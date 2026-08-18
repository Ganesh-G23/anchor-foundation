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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->nullable();
            $table->tinyInteger('order_type')->default(1)->comment('1: online, 2: offline');
            $table->integer('donation_type_id')->nullable();
            $table->integer('donation_id')->nullable();
            $table->tinyInteger('is_anonymous')->default(0)->comment('0: no, 1: yes');
            $table->string('donor_name')->nullable();
            $table->string('donor_email')->nullable();
            $table->string('donor_contact')->nullable();
            $table->text('comment')->nullable();
            $table->decimal('payment_gateway_charges', 10, 2)->default(0);
            $table->decimal('panel_charges', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('donation_amount', 10, 2)->default(0);
            $table->tinyInteger('payment_status')->default(0)->comment('0: pending, 1: success, 2: failed');
            $table->string('transaction_id')->nullable();
            $table->text('transaction_response')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
            
            $table->unique('order_number');
            $table->index('order_number');
            $table->index('donation_id');
            $table->index('order_type');
            $table->index('donation_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
