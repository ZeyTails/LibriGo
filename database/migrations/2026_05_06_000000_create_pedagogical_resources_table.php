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
        Schema::create('pedagogical_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type', 50);
            $table->longText('description')->nullable();
            $table->string('cover')->nullable();
            $table->string('language', 32)->nullable();
            $table->unsignedInteger('page_count')->nullable();

            $table->foreignId('uploaded_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            $table->string('department_code', 32)->nullable();
            $table->string('specialization_code')->nullable();
            $table->string('course_name')->nullable();
            $table->string('academic_year', 16)->nullable();
            $table->string('semester', 16)->nullable();
            $table->string('level', 50)->nullable();

            $table->string('file_format', 16);
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();

            $table->enum('visibility', ['private', 'teachers', 'students', 'public'])->default('private');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'archived'])->default('draft');
            $table->boolean('is_downloadable')->default(true);
            $table->boolean('is_readable_online')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['uploaded_by_user_id', 'status']);
            $table->index(['visibility', 'status']);
            $table->index(['department_code', 'specialization_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedagogical_resources');
    }
};
