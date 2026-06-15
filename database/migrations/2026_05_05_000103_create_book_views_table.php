<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id', 128)->nullable();
            $table->date('viewed_on');
            $table->timestamp('viewed_at');
            $table->timestamps();

            $table->index(['book_id', 'viewed_on']);
            $table->index(['viewed_on']);
            $table->unique(['book_id', 'user_id', 'viewed_on']);
            $table->unique(['book_id', 'session_id', 'viewed_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_views');
    }
};
