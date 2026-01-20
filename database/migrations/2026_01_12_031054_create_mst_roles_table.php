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
        Schema::create('mst_roles', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('name',32);
            $table->text('detail');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes('deleted_at', precision: 0)->comment("is this row deleted? if yes, since when?");;
        });

        // Schema::table('users', function(Blueprint $table){
        //     $table->foreignId('mst_roles_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_roles');
        Schema::table('users', function (Blueprint $table) {
           $table->dropForeign(['mst_roles']);
        });
    }
};
