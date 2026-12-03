<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('media', function (Blueprint $table) {
            $table->id(); $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 32)->default('public'); $table->string('path')->unique(); $table->string('original_name');
            $table->string('mime_type', 120); $table->unsignedBigInteger('size'); $table->unsignedInteger('width')->nullable(); $table->unsignedInteger('height')->nullable();
            $table->string('title')->nullable(); $table->string('alt_text')->nullable(); $table->text('description')->nullable(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('pages', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->string('template', 60)->default('standard');
            $table->string('status', 20)->default('draft')->index(); $table->timestamp('published_at')->nullable()->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id(); $table->foreignId('page_id')->constrained()->cascadeOnDelete(); $table->string('type', 60)->index(); $table->string('name');
            $table->unsignedInteger('position')->default(0); $table->boolean('is_enabled')->default(true)->index(); $table->string('status', 20)->default('published')->index();
            $table->json('content')->nullable(); $table->timestamps(); $table->unique(['page_id', 'position']);
        });
        Schema::create('page_seos', function (Blueprint $table) {
            $table->id(); $table->foreignId('page_id')->unique()->constrained()->cascadeOnDelete(); $table->string('meta_title')->nullable(); $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable(); $table->string('og_title')->nullable(); $table->text('og_description')->nullable(); $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete(); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('page_seos'); Schema::dropIfExists('page_sections'); Schema::dropIfExists('pages'); Schema::dropIfExists('media'); }
};
