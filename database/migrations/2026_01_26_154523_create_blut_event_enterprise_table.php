<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * enterprises who joined an event
     */
    public function up(): void
    {
        Schema::create('blut_event_enterprise', function (Blueprint $table) {
            $table->id();
            $table->string('idsibakul',10);
            $table->foreignId('schedule_id')->constrained('blut_event_schedules')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['idsibakul','schedule_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_enterprise');
    }
};
