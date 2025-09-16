<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImpactReport extends Model
{
    use HasFactory;

    protected $casts = [
        'environmental_management' => 'array',
    ];

    public $fillable = [
        'output_id',
        'land_indirectly_controlled',
        'area_of_trees_planted',
        'ecological_restoration_management_area',
        'number_of_farmers_managing_land_sustainably',
        'regulation_of_climate',
        'regulation_of_water_timing_and_flows',
        'erosion_control',
        'pollination',
        'natural_hazard_mitigation',
        'biodiversity_value',
        'nutrient_cycling',
        'maintenance_of_soil_quality',
        'co2_sequestered',
        'co2_reduced_emissions',
        'number_of_trees_added',
        'people_benefiting',
        'environmental_management',
    ];

    public function impactReportData(): HasMany
    {
        return $this->hasMany(ImpactReportDatum::class);
    }

    public function output(): BelongsTo
    {
        return $this->belongsTo(Output::class);
    }
}
