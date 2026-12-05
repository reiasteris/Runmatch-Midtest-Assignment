<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();
            // Keep the item if the shoe is deleted; the snapshot still shows what was recommended.
            $table->foreignId('shoe_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('ranking');
            $table->decimal('matching_score', 4, 1);   // 0.0 - 100.0
            $table->json('shoe_snapshot');
            $table->json('score_breakdown');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_items');
    }
};
