<?php

namespace App\Traits;

trait GraphsTrait
{
    /**
     * Returns the Co2 Reduced Emissions value
     *
     * @return int
     */
    public function co2ReducedEmissions()
    {
        return $this->calculateCo2Value('co2_reduced_emissions');
    }

    /**
     * Returns the Co2 Reduces Emissions
     *
     * @return array
     */
    public function co2ReducedEmissionData($range = 'monthly')
    {
        return $this->calculateCo2Data('co2_reduced_emissions', $range);
    }

    /**
     * Returns the Co2 Seqestered value
     *
     * @return int
     */
    public function co2Seqestered()
    {
        return $this->calculateCo2Value('co2_sequestered');
    }

    /**
     * Returns the Co2 Seqestereds values
     *
     * @return array
     */
    public function co2SequesteredData($range = 'monthly')
    {
        return $this->calculateCo2Data('co2_sequestered', $range);
    }

    /**
     * Returns the ecosystem service value
     *
     * @return int
     */
    public function ecosystemServiceValue($type)
    {
        return $this->calculateCo2Value($type);
    }

    /**
     * Returns the various ecosystem service values
     *
     * @param  string  $range
     * @return array
     */
    public function ecosystemServiceValues($range = 'monthly')
    {
        if (! $this->impactReport) {
            return [];
        }

        $types = [
            'regulation_of_climate',
            'regulation_of_water_timing_and_flows',
            'erosion_control',
            'maintenance_of_soil_quality',
            'pollination',
            'natural_hazard_mitigation',
            'biodiversity_value',
            'nutrient_cycling',
        ];

        $data = [];

        foreach ($types as $type) {
            if ($this->impactReport->$type) {
                $data[$type] = $this->calculateCo2Data($type, $range);
            }
        }

        return $data;
    }

    /**
     * Returns the histories for the graph
     *
     * @param  string  $range  monthly or yearly
     * @return array
     */
    public function graphHistories($range = 'monthly')
    {
        $histories = $this->projectHistories();

        if ($range == 'yearly') {
            $histories->where('month', 12);
        }

        return $histories->get();
    }

    /**
     * Returns the labels for the graph
     *
     * @param  string  $range  monthly or yearly
     * @return array
     */
    public function graphLabels($range = 'monthly')
    {
        $histories = $this->graphHistories($range);

        $labels = [];

        foreach ($histories as $history) {
            if ($range == 'monthly') {
                $labels[] = "'".$history->month.'-'.$history->year."'";
            } else {
                $labels[] = "'".$history->year."'";
            }
        }

        if ($range == 'monthly') {
            $labels[] = "'".date('m').'-'.date('Y')."'";
        } else {
            $labels[] = "'".date('Y')."'";
        }

        return $labels;
    }

    /**
     * Returns the land indirectly controlled data
     *
     * @return array
     */
    public function landIndirectlyControlledData($range = 'monthly')
    {
        $histories = $this->graphHistories($range);

        $value = 0;
        $data = [];

        foreach ($histories as $history) {
            $monthlyRate = $history->land_indirectly_controlled / 12;

            $value += round($monthlyRate * $this->impactArea($history->year) / 100);

            $data[] = $value;
        }

        $value += $this->sustainablyManaged(true);

        if (! is_numeric($value)) {
            $value = 0;
        }

        $data[] = $value;

        return $data;
    }

    /**
     * Number of farmers data
     *
     * @param  string  $range
     * @return array
     */
    public function numberOfFarmersData($range = 'monthly')
    {
        $histories = $this->graphHistories($range);

        $data = [];

        foreach ($histories as $history) {
            $data[] = $history->land_managers;
        }

        $data[] = $this->landManagers->unique()->count();

        return $data;
    }

    /**
     * Number of trees added
     *
     * @return int
     */
    public function numberOfTreesAdded()
    {
        $sustainablyManaged = $this->sustainablyManaged();

        if ($sustainablyManaged == 'n/a') {
            return 0;
        }

        $data = $this->impactReportDataByType('number_of_trees_added');

        $impactRateOfAccrual = $this->impactRateOfAccrual('number_of_trees_added');

        return $sustainablyManaged * $impactRateOfAccrual / 100 * $data->number_of_trees;
    }

    /**
     * Number of trees added data
     *
     * @param  string  $range
     * @return data
     */
    public function numberOfTreesAddedData($range = 'monthly')
    {
        $histories = $this->graphHistories($range);

        $numberOfTreesAddedData = $this->impactReportDataByType('number_of_trees_added');

        $data = [];

        foreach ($histories as $history) {
            $impactRateOfAccrual = $this->impactRateOfAccrual('number_of_trees_added', $history->year);

            $data[] = round($history->land_indirectly_controlled * $this->impactArea($history->year) / 100 * $impactRateOfAccrual / 100 * $numberOfTreesAddedData->number_of_trees);
        }

        $data[] = $this->numberOfTreesAdded();

        return $data;
    }

    /**
     * Works out the number of people the project is benefiting
     *
     * @return int
     */
    public function peopleBenefiting()
    {
        $peopleBenefitingData = $this->impactReportDataByType('people_benefiting');

        $impactRateOfAccrual = $this->impactRateOfAccrual('people_benefiting');

        return $this->landManagers->unique()->count() * $impactRateOfAccrual / 100 * $peopleBenefitingData->number_of_people;
    }

    /**
     * People Benefit Data
     *
     * @param  string  $range
     * @return array
     */
    public function peopleBenefitingData($range = 'monthly')
    {
        $histories = $this->graphHistories($range);

        $peopleBenefitingData = $this->impactReportDataByType('people_benefiting');

        $data = [];

        foreach ($histories as $history) {
            $impactRateOfAccrual = $this->impactRateOfAccrual('people_benefiting', $history->year);

            $data[] = $history->land_managers * $impactRateOfAccrual / 100 * $peopleBenefitingData->number_of_people;
        }

        $data[] = $this->peopleBenefiting();

        return $data;
    }

    /**
     * Returns the calculated Co2 value
     *
     * @return int
     */
    protected function calculateCo2Value($type)
    {
        $sustainablyManaged = $this->sustainablyManaged();

        if ($sustainablyManaged == 'n/a') {
            return 0;
        }

        $data = $this->impactReportDataByType($type);

        $co2Ha = $data->co2_ha;

        $impactRateOfAccrual = $this->impactRateOfAccrual($type);

        return $sustainablyManaged * $impactRateOfAccrual / 100 * $co2Ha;
    }

    /**
     * Returns the calculated Co2 Data
     *
     * @param  string  $type
     * @param  string  $range  monthly or yearly
     * @return array
     */
    protected function calculateCo2Data($type, $range = 'monthly')
    {
        $histories = $this->graphHistories($range);

        $data = [];

        foreach ($histories as $history) {
            $impactArea = $this->impactArea($history->year);

            if (! $history->land_indirectly_controlled || ! $impactArea) {
                $data[] = 0;

                continue;
            }

            $sustainablyManaged = round($history->land_indirectly_controlled * $impactArea / 100);

            $impactRateOfAccrual = $this->impactRateOfAccrual($type, $history->year);

            $impactReportData = $this->impactReportDataByType($type);
            $co2Ha = 0;
            if ($impactReportData) {
                $co2Ha = $impactReportData->co2_ha;
            }

            if (is_numeric($sustainablyManaged) && is_numeric($impactRateOfAccrual) && is_numeric($co2Ha)) {
                $data[] = $sustainablyManaged * $impactRateOfAccrual / 100 * $co2Ha;
            } else {
                $data[] = 0;
            }
        }

        return $data;
    }
}
