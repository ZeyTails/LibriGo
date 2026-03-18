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
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->unique();
            $table->string('status')->default('en_attente');
            $table->string('payment_method')->default('standard');
            $table->string('phone_prefix', 4)->nullable();
            $table->string('phone_number', 16)->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('fee', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->decimal('fee_rate', 5, 4)->default(0);
            $table->string('currency', 8)->default('XOF');
            $table->timestamp('placed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
