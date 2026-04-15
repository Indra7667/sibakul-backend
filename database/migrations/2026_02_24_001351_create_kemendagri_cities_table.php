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
        Schema::create('kemendagri_cities', function (Blueprint $table) {
            $table->char('id', 4)->primary(true)->autoIncrement();
            $table->char('province_id', 2);
            $table->string('name');
            // $table->foreignId('province_id')->constrained('kemendagri_provinces')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->foreign('province_id')->references('id')->on('kemendagri_provinces')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kemendagri_cities');
    }
};
