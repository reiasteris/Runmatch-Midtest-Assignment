<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shoes', function (Blueprint $table) {
            $table->id();
            // A brand cannot be deleted while it still has shoes.
            $table->foreignId('brand_id')->constrained()->restrictOnDelete();
            $table->string('model', 150);
            $table->date('release_date')->nullable();      // CSV "2025-01" is stored as 2025-01-01
            $table->string('release_region', 20)->nullable();
            $table->string('category', 30);
            // Specs are nullable: a missing value is never treated as a match.
            $table->decimal('weight_g', 5, 1)->nullable();
            $table->decimal('heel_drop_mm', 3, 1)->nullable();
            $table->decimal('stack_height_mm', 4, 1)->nullable();
            $table->boolean('has_carbon_plate')->default(false);
            $table->string('midsole')->nullable();
            $table->string('outsole')->nullable();
            $table->unsignedTinyInteger('score')->nullable();   // CSV "Score" (source not stated in the CSV)
            $table->unsignedInteger('msrp_idr')->nullable();    // converted USD MSRP, not a local retail price
            $table->timestamps();

            $table->unique(['brand_id', 'model']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shoes');
    }
};
