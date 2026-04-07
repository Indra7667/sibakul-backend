<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * unregistered enterprises who joined an event
     */
    public function up(): void
    {
        Schema::create('plut_event_enterprise', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name',64);
            $table->string('company_name',64);
            $table->foreignId('owner_whatsapp_code')->constrained('mst_countrycode')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('owner_whatsapp',20)->comment('without first digit');
            $table->foreignId('company_whatsapp_code')->constrained('mst_countrycode')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('company_whatsapp',20)->comment('without first digit');
            $table->string('company_address')->comment('street');
            $table->foreignId('schedule_id')->constrained('plut_event_schedules')->cascadeOnDelete()->cascadeOnUpdate();
            $table->char('village_id', 10)->comment("might need to change this to 4 char instead (changing kemendagri's id to nested instead of piramid-shaped)");
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['owner_name','owner_whatsapp','schedule_id'],"uniqueOwnerSchedule");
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
