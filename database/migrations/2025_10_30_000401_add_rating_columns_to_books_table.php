<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->unsignedInteger('ratings_count')->default(0)->after('discount_price');
            $table->unsignedInteger('ratings_sum')->default(0)->after('ratings_count');
            $table->decimal('avg_rating', 3, 2)->nullable()->after('ratings_sum');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['ratings_count', 'ratings_sum', 'avg_rating']);
        });
    }
};
