<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // snapshot penerima saat checkout
            $table->string('recipient_name', 100);
            $table->string('phone', 20);
            $table->text('shipping_address');
            $table->string('city', 100);
            $table->string('postal_code', 10)->nullable();
            $table->text('notes')->nullable();

            $table->unsignedBigInteger('subtotal');
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->unsignedBigInteger('total');

            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_method', 30)->default('cod');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
