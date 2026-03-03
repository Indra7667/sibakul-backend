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
        Schema::create('user_employments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('description')->nullable();
            // $table->foreignId('province_id')->constrained('kemendagri_provinces')->cascadeOnDelete()->cascadeOnUpdate();
            $table->char('city_id', 4);
            $table->timestamp('is_province')->comment("should this employee handle province-level data? if yes, since when?")->nullable();
            $table->timestamp('since')->nullable();
            $table->timestamp('until')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes('deleted_at', precision: 0)->comment("is this row deleted? if yes, since when?");

            $table->foreign('city_id')->references('id')->on('kemendagri_cities')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_employments');
    }
};
