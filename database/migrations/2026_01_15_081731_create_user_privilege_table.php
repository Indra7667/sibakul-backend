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
        Schema::create('user_privilege', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            $table->unsignedSmallInteger('mst_privilege_id');
            $table->foreign('mst_privilege_id')
                    ->references('id')
                    ->on('mst_privileges')
                    ->constrained()
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();

            $table->timestamp('can_create')->nullable();
            $table->timestamp('can_read')->nullable()->useCurrent();
            $table->timestamp('can_update')->nullable();
            $table->timestamp('can_delete')->nullable();

            $table->timestamp('since')->nullable()->useCurrent();
            $table->timestamp('until')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['user_id', 'mst_privilege_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_privileges');
    }
};
