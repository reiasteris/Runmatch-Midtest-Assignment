<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds optional product image, store links and a short description to shoes.
 * Purely additive: every column is nullable, so existing rows keep working
 * (the UI shows a placeholder / hides the buttons when a value is missing).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shoes', function (Blueprint $table) {
            $table->string('image_url', 2048)->nullable()->after('msrp_idr');
            $table->string('product_url', 2048)->nullable()->after('image_url');    // where to buy / find in store
            $table->string('official_url', 2048)->nullable()->after('product_url'); // manufacturer page
            $table->text('description')->nullable()->after('official_url');
        });
    }

    public function down(): void
    {
        Schema::table('shoes', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'product_url', 'official_url', 'description']);
        });
    }
};
