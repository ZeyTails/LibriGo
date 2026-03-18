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
        if (Schema::hasTable('pedagogical_resource_attachments')) {
            Schema::table('pedagogical_resource_attachments', function (Blueprint $table) {
                if (! $this->hasPedagogicalResourceForeignKey()) {
                    $table->foreign('pedagogical_resource_id', 'pra_resource_fk')
                        ->references('id')
                        ->on('pedagogical_resources')
                        ->cascadeOnDelete();
                }

                if (! Schema::hasIndex('pedagogical_resource_attachments', 'pra_resource_order_idx')) {
                    $table->index(['pedagogical_resource_id', 'display_order'], 'pra_resource_order_idx');
                }
            });

            return;
        }

        Schema::create('pedagogical_resource_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedagogical_resource_id');
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('file_format', 16);
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->timestamps();

            $table->foreign('pedagogical_resource_id', 'pra_resource_fk')
                ->references('id')
                ->on('pedagogical_resources')
                ->cascadeOnDelete();

            $table->index(['pedagogical_resource_id', 'display_order'], 'pra_resource_order_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedagogical_resource_attachments');
    }

    private function hasPedagogicalResourceForeignKey(): bool
    {
        foreach (Schema::getForeignKeys('pedagogical_resource_attachments') as $foreignKey) {
            if (
                $foreignKey['columns'] === ['pedagogical_resource_id']
                && $foreignKey['foreign_table'] === 'pedagogical_resources'
                && $foreignKey['foreign_columns'] === ['id']
            ) {
                return true;
            }
        }

        return false;
    }
};
