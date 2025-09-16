<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum ImpactReportTypeEnum: string
{
    use InteractWithEnum;

    // FE: Advanced Metrics
    case CO2_SEQUESTERED = 'co2_sequestered';
    case CO2_REDUCED_EMISSIONS = 'co2_reduced_emissions';
    case NUMBER_OF_TREES_ADDED = 'number_of_trees_added';
    case PEOPLE_BENEFITING = 'people_benefiting';

    // FE: Ecosystem Service Metric Reporting (IRIS: PD8494)
    case REGULATION_OF_CLIMATE = 'regulation_of_climate';
    case REGULATION_OF_WATER_TIMING_AND_FLOWS = 'regulation_of_water_timing_and_flows';
    case EROSION_CONTROL = 'erosion_control';
    case MAINTENANCE_OF_SOIL_QUALITY = 'maintenance_of_soil_quality';
    case POLLINATION = 'pollination';
    case NATURAL_HAZARD_MITIGATION = 'natural_hazard_mitigation';
    case BIODIVERSITY_VALUE = 'biodiversity_value';
    case NUTRIENT_CYCLING = 'nutrient_cycling';

    public function label(): string
    {
        switch ($this) {
            case self::CO2_SEQUESTERED:
                return 'Estimated Greenhouse Gas Emissions Sequestered – (IRIS PI9878)';
            case self::CO2_REDUCED_EMISSIONS:
                return 'Estimated Greenhouse Gas Emissions Avoided – (IRIS: PI2764).';
            case self::NUMBER_OF_TREES_ADDED:
                return 'Number of trees added.';
            case self::PEOPLE_BENEFITING:
                return 'Number of People Directly Benefiting from Sustainably Managed Land.';
            case self::REGULATION_OF_CLIMATE:
                return 'Regulation of Climate (Carbon Sequestration Value).';
            case self::REGULATION_OF_WATER_TIMING_AND_FLOWS:
                return 'Regulation of Water Timing and Flows.';
            case self::EROSION_CONTROL:
                return 'Erosion Control.';
            case self::POLLINATION:
                return 'Pollination.';
            case self::NATURAL_HAZARD_MITIGATION:
                return 'Natural Hazard Mitigation.';
            case self::BIODIVERSITY_VALUE:
                return 'Biodiversity Value.';
            case self::NUTRIENT_CYCLING:
                return 'Nutrient Cycling.';
            case self::MAINTENANCE_OF_SOIL_QUALITY:
                return 'Maintenance of soil quality.';
            default:
                return 'No description available.';
        }
    }

    public function description(string $value): string
    {
        return '';
    }
}
