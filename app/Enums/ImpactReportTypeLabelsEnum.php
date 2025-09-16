<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum ImpactReportTypeLabelsEnum: string
{
    use InteractWithEnum;

    case REGULATION_OF_CLIMATE = 'regulation_of_climate';
    case REGULATION_OF_WATER_TIMING_AND_FLOWS = 'regulation_of_water_timing_and_flows';
    case EROSION_CONTROL = 'erosion_control';
    case POLLINATION = 'pollination';
    case NATURAL_HAZARD_MITIGATION = 'natural_hazard_mitigation';
    case BIODIVERSITY_VALUE = 'biodiversity_value';
    case NUTRIENT_CYCLING = 'nutrient_cycling';
    case MAINTENANCE_OF_SOIL_QUALITY = 'maintenance_of_soil_quality';
    case CO2_SEQUESTERED = 'co2_sequestered';
    case CO2_REDUCED_EMISSIONS = 'co2_reduced_emissions';
    case NUMBER_OF_TREES_ADDED = 'number_of_trees_added';
    case PEOPLE_BENEFITING = 'people_benefiting';

    public function label(string $value): string
    {
        return '';
    }
}
