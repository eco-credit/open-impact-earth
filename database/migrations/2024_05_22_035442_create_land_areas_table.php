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
        Schema::create('land_areas', function (Blueprint $table) {
            $table->id();
            $table->string('units');
            $table->float('value');
            $table->foreignId('land_manager_id');
            $table->foreignId('georeference_id');
            $table->foreignId('output_id');
            $table->foreignId('milestone_id')->nullable();
            $table->timestamp('import_timestamp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('land_areas');
    }
};
