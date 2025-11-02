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
        Schema::create('digital_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('modern_publisher')->nullable(); // editeurs moderne
            $table->date('modern_publication_date')->nullable(); // date de parution moderne
            $table->enum('file_format', ['pdf', 'epub', 'cbr'])->default('pdf'); // format_fichier
            $table->unsignedInteger('file_size_mb')->nullable(); // taille du fichier (MB)
            $table->timestamps();

            $table->unique('book_id'); // one-to-one relation
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digital_books');
    }
};

