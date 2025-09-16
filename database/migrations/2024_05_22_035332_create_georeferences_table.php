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
        Schema::create('georeferences', function (Blueprint $table) {
            $table->id();
            $table->float('latitude');
            $table->float('longitude');
            $table->string('tenure')->nullable();
            $table->string('type')->nullable();
            $table->foreignId('land_area_id')->nullable();
            $table->foreignId('land_manager_id');
            $table->foreignId('output_id');
            $table->timestamp('import_timestamp')->nullable();
            $table->string('name');
            $table->boolean('centre')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('georeferences');
    }
};
