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
        Schema::create('impact_reports', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('output_id')->index()->unsigned();

            $table->json('environmental_management')->nullable();

            $columns = [
                'land_indirectly_controlled',
                'area_of_trees_planted',
                'ecological_restoration_management_area',
                'number_of_farmers_managing_land_sustainably',
                'regulation_of_climate',
                'regulation_of_water_timing_and_flows',
                'erosion_control',
                'maintenance_of_soil_quality',
                'pollination',
                'natural_hazard_mitigation',
                'biodiversity_value',
                'nutrient_cycling',
                'co2_sequestered',
                'co2_reduced_emissions',
                'number_of_trees_added',
                'people_benefiting',
            ];

            foreach ($columns as $column) {
                $table->boolean($column)->default(0);
            }

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('impact_reports');
    }
};
