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
        Schema::create('impact_report_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('impact_report_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->decimal('co2_ha', 8, 2)->nullable();
            $table->integer('number_of_trees')->nullable();
            $table->integer('number_of_people')->nullable();
            $table->string('basis_of_assumption')->nullable();
            $table->json('years')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('impact_report_data');
    }
};
