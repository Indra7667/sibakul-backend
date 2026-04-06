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
        Schema::create('kemendagri_villages', function (Blueprint $table) {
            $table->char('id', 10)->primary(true)->autoIncrement();
            $table->char('district_id', 6); // 6 for kemendagri, 7 for geospatial
            $table->string('name');
            $table->timestamps();

            $table->foreign('district_id')->references('id')->on('kemendagri_districts')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kemendagri_villages');
    }
};
