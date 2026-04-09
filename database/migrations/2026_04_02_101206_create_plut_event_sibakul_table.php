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
        Schema::create('plut_event_sibakul', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pemilik_id');
            $table->foreignId('schedule_id')->constrained('plut_event_schedules')->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('is_backup')->comment('apakah merupakan` peserta cadangan')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['pemilik_id','schedule_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plut_event_sibakul');
    }
};
