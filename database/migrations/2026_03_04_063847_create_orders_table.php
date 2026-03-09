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
            
        $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 

        $table->foreignId('prescription_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete();

        $table->string('order_number')->unique();

        $table->enum('payment_method', ['cod', 'e_wallet']);

        $table->enum('status', [
            'waiting_prescription_validation',
            'pending_payment',
            'paid',
            'processing',
            'shipped',
            'completed',
            'cancelled',
            'rejected'
        ]);

        $table->decimal('subtotal', 12, 2);
        $table->decimal('shipping_cost', 12, 2)->default(15000.00);
        $table->decimal('total', 12, 2);

        $table->string('recipient_name');
        $table->string('recipient_phone');
        $table->string('postal_code');
        $table->text('full_address');

        $table->string('payment_reference')->nullable();
        $table->string('snap_token')->nullable();
        $table->text('admin_notes')->nullable();

        $table->timestamps();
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