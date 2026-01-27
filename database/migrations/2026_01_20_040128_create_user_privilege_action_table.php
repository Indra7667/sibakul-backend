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
        Schema::create('user_privilege_action', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_privilege_id')->constrained('user_privilege')->cascadeOnDelete()->cascadeOnUpdate();

            $table->unsignedTinyInteger('mst_action_id')->comment('what action to do in this privilege');
            $table->foreign('mst_action_id')
                ->references('id')
                ->on('mst_actions')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->timestamp('since')->nullable()->useCurrent();
            $table->timestamp('until')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['user_privilege_id', 'mst_action_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_privilege_actions');
    }
};
