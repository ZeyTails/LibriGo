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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn')->unique();
            $table->string('cover')->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('long_description')->nullable();
            $table->string('language', 32)->nullable();

            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('genre_id')->constrained('genres');
            $table->json('tags')->nullable();

            $table->string('publisher')->nullable(); // editeur
            $table->string('author')->nullable(); // auteur
            $table->date('publication_date')->nullable(); // date de parution
            $table->unsignedInteger('page_count')->nullable(); // nbr de pages
            $table->enum('edition_type', ['Papier', 'Numerique']); // type_edition
            $table->string('publication_city')->nullable();
            $table->string('publication_country')->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->unsignedInteger('discount_price')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
