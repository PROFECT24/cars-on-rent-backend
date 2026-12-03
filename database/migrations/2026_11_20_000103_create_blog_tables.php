<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('slug')->unique(); $table->text('description')->nullable(); $table->timestamps(); });
        Schema::create('tags', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('slug')->unique(); $table->timestamps(); });
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title'); $table->string('slug')->unique(); $table->string('legacy_id')->nullable()->unique(); $table->text('excerpt')->nullable(); $table->longText('body');
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete(); $table->string('status', 20)->default('draft')->index(); $table->timestamp('published_at')->nullable()->index();
            $table->string('meta_title')->nullable(); $table->text('meta_description')->nullable(); $table->string('canonical_url')->nullable(); $table->string('og_title')->nullable(); $table->text('og_description')->nullable(); $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('post_tag', function (Blueprint $table) { $table->foreignId('post_id')->constrained()->cascadeOnDelete(); $table->foreignId('tag_id')->constrained()->cascadeOnDelete(); $table->primary(['post_id', 'tag_id']); });
    }
    public function down(): void { Schema::dropIfExists('post_tag'); Schema::dropIfExists('posts'); Schema::dropIfExists('tags'); Schema::dropIfExists('categories'); }
};
