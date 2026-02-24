<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * tenant of teras who joined an event
     */
    public function up(): void
    {
        Schema::create('blut_event_tenant', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('tenant_id')->comment('idk what tm use for unique identifier');
            $table->foreignId('schedule_id')->constrained('blut_event_schedules')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['tenant_id','schedule_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_tenant');
    }
};
