<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->string('code', 25)->unique();
            $table->string('name');
            $table->string('facility_type', 40);
            $table->unsignedInteger('capacity');
            $table->unsignedSmallInteger('floor')->default(1);
            $table->json('specifications')->nullable();
            $table->decimal('hourly_operational_cost', 12, 2)->default(0);
            $table->boolean('requires_tech_approval')->default(true);
            $table->string('status', 20)->default('available');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['facility_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
