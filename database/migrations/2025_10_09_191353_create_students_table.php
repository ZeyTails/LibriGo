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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('major', ['ITER', 'GMPE', 'ICRH', 'SEG', 'IAA', 'GCV'])->default('ITER'); // Filière
            $table->enum('level', ['Licence 1', 'Licence 2', 'Licence 3', 'Master 1', 'Master 2'])->default('Licence 1'); // Niveau

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');    }
};
