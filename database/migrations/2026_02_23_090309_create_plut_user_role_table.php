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
        Schema::create('plut_user_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('plut_mst_role_id')->constrained('plut_mst_roles')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('level')->comment("only if exists, require cross-check")->nullable();
            $table->string('description')->nullable();
            $table->timestamp('since')->nullable();
            $table->timestamp('until')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plut_user_role');
    }
};
