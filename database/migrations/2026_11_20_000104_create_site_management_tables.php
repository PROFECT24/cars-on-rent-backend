<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('navigation_menus', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('location', 40)->unique(); $table->timestamps(); });
        Schema::create('navigation_items', function (Blueprint $table) { $table->id(); $table->foreignId('navigation_menu_id')->constrained()->cascadeOnDelete(); $table->foreignId('parent_id')->nullable()->constrained('navigation_items')->cascadeOnDelete(); $table->string('label'); $table->string('url'); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); });
        Schema::create('website_settings', function (Blueprint $table) { $table->id(); $table->string('key')->unique(); $table->text('value')->nullable(); $table->string('type', 30)->default('text'); $table->timestamps(); });
        Schema::create('redirects', function (Blueprint $table) { $table->id(); $table->string('from_path')->unique(); $table->string('to_path'); $table->unsignedSmallInteger('status_code')->default(301); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); });
        Schema::create('activity_logs', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('event'); $table->nullableMorphs('subject'); $table->json('properties')->nullable(); $table->ipAddress('ip_address')->nullable(); $table->timestamps(); });
    }
    public function down(): void { foreach (['activity_logs','redirects','website_settings','navigation_items','navigation_menus'] as $table) Schema::dropIfExists($table); }
};
