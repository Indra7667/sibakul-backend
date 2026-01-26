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
        Schema::create('event_tenants', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('tenant_id')->comment('idk what tm use for unique identifier');
            $table->foreignId('event_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes('deleted_at', precision: 0)->comment("is this row deleted? if yes, since when?");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_tenants');
    }
};
