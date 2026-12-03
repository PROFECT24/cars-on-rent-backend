<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('travel_packages', function (Blueprint $table) {
            $table->string('badge')->default('TRAVEL PACKAGE');
            $table->string('region')->nullable();
            $table->string('duration')->nullable();
            $table->string('group_size')->default('2-6 People');
            $table->string('vehicle')->default('SUV / Tempo');
        });
    }

    public function down(): void
    {
        Schema::table('travel_packages', function (Blueprint $table) {
            $table->dropColumn(['badge', 'region', 'duration', 'group_size', 'vehicle']);
        });
    }
};
