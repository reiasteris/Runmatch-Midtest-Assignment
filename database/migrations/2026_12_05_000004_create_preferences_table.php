<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            // NULL in any column below means "Any / doesn't matter".
            $table->string('purpose', 30)->nullable();       // a shoe category
            $table->unsignedInteger('max_budget_idr')->nullable();
            $table->string('cushioning', 10)->nullable();    // low | medium | high
            $table->string('weight_pref', 10)->nullable();   // light | medium | heavy
            $table->string('drop_pref', 10)->nullable();     // low | medium | high
            $table->string('carbon_pref', 5)->nullable();    // yes | no
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preferences');
    }
};
