<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('review_id')->nullable()->constrained('book_reviews')->nullOnDelete();

            // Emprunts uniquement physiques
            $table->string('status', 24)->default('reserved'); // enum in model

            $table->timestamp('starts_at')->nullable();       // date d'emprunt
            $table->timestamp('pickup_at')->nullable();       // date de récupération/livraison
            $table->timestamp('due_at')->nullable();          // échéance prévue
            $table->timestamp('returned_at')->nullable();     // date de retour
            $table->boolean('returned_on_time')->default(false);

            $table->unsignedInteger('late_days')->default(0);
            $table->unsignedInteger('late_fee')->default(0);

            $table->timestamp('renewal_requested_at')->nullable();
            $table->unsignedTinyInteger('renewals_count')->default(0);

            $table->string('delivery_method', 50)->nullable();
            $table->string('pickup_location')->nullable();
            $table->string('contact_name')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
