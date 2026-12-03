<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('fleet_vehicles', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('badge')->nullable(); $table->foreignId('image_id')->nullable()->constrained('media')->nullOnDelete(); $table->string('image_alt')->nullable(); $table->string('enquiry_label')->default('Enquire on WhatsApp'); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('fleet_features', function (Blueprint $table) { $table->id(); $table->foreignId('fleet_vehicle_id')->constrained()->cascadeOnDelete(); $table->string('icon', 40)->default('check'); $table->string('text'); $table->unsignedInteger('position')->default(0); $table->timestamps(); });
        Schema::create('destinations', function (Blueprint $table) { $table->id(); $table->string('name'); $table->text('description'); $table->foreignId('image_id')->nullable()->constrained('media')->nullOnDelete(); $table->string('image_alt')->nullable(); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); $table->softDeletes(); });
        Schema::create('services', function (Blueprint $table) { $table->id(); $table->string('icon', 40); $table->string('title'); $table->text('description'); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); $table->softDeletes(); });
        Schema::create('gallery_images', function (Blueprint $table) { $table->id(); $table->foreignId('media_id')->unique()->constrained('media')->cascadeOnDelete(); $table->string('title')->nullable(); $table->text('description')->nullable(); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); $table->softDeletes(); });
        Schema::create('banners', function (Blueprint $table) { $table->id(); $table->string('title')->nullable(); $table->text('description')->nullable(); $table->foreignId('image_id')->nullable()->constrained('media')->nullOnDelete(); $table->string('image_alt')->nullable(); $table->string('button_label')->nullable(); $table->string('button_url')->nullable(); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); $table->softDeletes(); });
        Schema::create('testimonials', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('designation')->nullable(); $table->text('body'); $table->unsignedTinyInteger('rating')->nullable(); $table->foreignId('image_id')->nullable()->constrained('media')->nullOnDelete(); $table->unsignedInteger('position')->default(0); $table->boolean('is_active')->default(true)->index(); $table->timestamps(); $table->softDeletes(); });
    }
    public function down(): void { foreach (['testimonials','banners','gallery_images','services','destinations','fleet_features','fleet_vehicles'] as $table) Schema::dropIfExists($table); }
};
