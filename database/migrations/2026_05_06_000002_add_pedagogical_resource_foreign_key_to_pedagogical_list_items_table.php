<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pedagogical_list_items') || ! Schema::hasTable('pedagogical_resources')) {
            return;
        }

        if (DB::getDriverName() === 'sqlite' || $this->foreignKeyExists()) {
            return;
        }

        Schema::table('pedagogical_list_items', function (Blueprint $table) {
            $table->foreign('pedagogical_resource_id')
                ->references('id')
                ->on('pedagogical_resources')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('pedagogical_list_items') || DB::getDriverName() === 'sqlite' || ! $this->foreignKeyExists()) {
            return;
        }

        Schema::table('pedagogical_list_items', function (Blueprint $table) {
            $table->dropForeign(['pedagogical_resource_id']);
        });
    }

    private function foreignKeyExists(): bool
    {
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'pedagogical_list_items')
            ->where('CONSTRAINT_NAME', 'pedagogical_list_items_pedagogical_resource_id_foreign')
            ->exists();
    }
};
