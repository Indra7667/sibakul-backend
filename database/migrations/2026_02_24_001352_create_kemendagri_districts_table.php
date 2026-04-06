<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kemendagri_districts', function (Blueprint $table) {
            $table->char('id', 6)->primary(true)->autoIncrement(); // 6 for kemendagri, 7 for geospatial
            $table->char('city_id', 4);
            $table->string('name');
            $table->timestamps();

            $table->foreign('city_id')->references('id')->on('kemendagri_cities')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kemendagri_districts');
    }
};
