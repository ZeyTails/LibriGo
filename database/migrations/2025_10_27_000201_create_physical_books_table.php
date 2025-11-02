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
        Schema::create('physical_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->unsignedInteger('weight_g')->nullable(); // poids (g)
            $table->decimal('height_cm', 8, 2)->nullable(); // hauteur_cm
            $table->decimal('width_cm', 8, 2)->nullable(); // largeur_cm
            $table->decimal('thickness_cm', 8, 2)->nullable(); // epaisseur_cm
            $table->unsignedInteger('copies_total')->default(0); // copies_total
            $table->unsignedInteger('copies_available')->default(0); // copies_disponibles
            $table->timestamps();

            $table->unique('book_id'); // one-to-one relation
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('physical_books');
    }
};
