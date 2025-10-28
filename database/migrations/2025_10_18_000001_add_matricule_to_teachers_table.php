<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('teachers', 'matricule')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->string('matricule')->unique()->after('specializations');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('teachers', 'matricule')) {
            Schema::table('teachers', function (Blueprint $table) {
                if (Schema::hasColumn('teachers', 'matricule')) {
                    $table->dropUnique('teachers_matricule_unique');
                    $table->dropColumn('matricule');
                }
            });
        }
    }
};
