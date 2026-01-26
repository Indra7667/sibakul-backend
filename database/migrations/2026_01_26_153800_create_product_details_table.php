<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * product data for specific pages
     */
    public function up(): void
    {
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('dimension_prefix')->constrained('mst_prefixes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('width',5,2)->nullable()->comment('dimension x');
            $table->decimal('height',5,2)->nullable()->comment('dimension y');
            $table->decimal('length',5,2)->nullable()->comment('dimension z');
            $table->foreignId('weight_prefix')->constrained('mst_prefixes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('weight', 5,2)->nullable(); // 3 whole + 2 behind comma
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            // has no deleted_at. deleteable only if the main data is deleted
        });
    }

    /**s
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_details');
    }
};
