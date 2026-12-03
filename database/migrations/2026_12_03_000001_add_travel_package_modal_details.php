<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('travel_packages', function (Blueprint $table) {
            $table->json('inclusions')->nullable();
        });

        Schema::create('travel_package_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->unique(['travel_package_id', 'media_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_package_images');

        Schema::table('travel_packages', function (Blueprint $table) {
            $table->dropColumn('inclusions');
        });
    }
};
