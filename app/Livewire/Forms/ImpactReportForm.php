<?php

namespace App\Livewire\Forms;

use App\Enums\ImpactReportTypeEnum;
use App\Models\ImpactReport;
use App\Models\Output;
use Livewire\Form;

class ImpactReportForm extends Form
{
    public ImpactReport $impactReport;

    public Output $output;

    public $environmental_management = [];

    public ?bool $land_indirectly_controlled;

    public ?bool $area_of_trees_planted;

    public ?bool $ecological_restoration_management_area;

    public ?bool $number_of_farmers_managing_land_sustainably;

    public ?bool $co2_sequestered;

    public ?bool $co2_reduced_emissions;

    public ?bool $number_of_trees_added;

    public ?bool $people_benefiting;

    public ?bool $regulation_of_climate;

    public ?bool $regulation_of_water_timing_and_flows;

    public ?bool $erosion_control;

    public ?bool $maintenance_of_soil_quality;

    public ?bool $pollination;

    public ?bool $natural_hazard_mitigation;

    public ?bool $biodiversity_value;

    public ?bool $nutrient_cycling;

    public array $datums = [];

    protected array $rules = [
        'environmental_management.*' => 'nullable|numeric|min:0|max:100',
        'land_indirectly_controlled' => 'nullable|bool',
        'area_of_trees_planted' => 'nullable|bool',
        'ecological_restoration_management_area' => 'nullable|bool',
        'number_of_farmers_managing_land_sustainably' => 'nullable|bool',
        'co2_sequestered' => 'nullable|bool',
        'co2_reduced_emissions' => 'nullable|bool',
        'number_of_trees_added' => 'nullable|bool',
        'people_benefiting' => 'nullable|bool',
        'regulation_of_climate' => 'nullable|bool',
        'regulation_of_water_timing_and_flows' => 'nullable|bool',
        'erosion_control' => 'nullable|bool',
        'maintenance_of_soil_quality' => 'nullable|bool',
        'pollination' => 'nullable|bool',
        'natural_hazard_mitigation' => 'nullable|bool',
        'biodiversity_value' => 'nullable|bool',
        'nutrient_cycling' => 'nullable|bool',
    ];

    protected array $messages = [
        'environmental_management.*.required' => 'Required.',
        'environmental_management.*.numeric' => 'Must be a number.',
        'environmental_management.*.min' => 'Must be at least :min.',
        'environmental_management.*.max' => 'Must not be greater than :max.',
    ];

    public function setImpactReport(Output $output, ImpactReport $impactReport): void
    {
        $this->output = $output;
        $this->impactReport = $impactReport;
        $this->environmental_management = $impactReport->environmental_management ?? array_fill(1, 10, '');
        $this->land_indirectly_controlled = (bool) $impactReport->land_indirectly_controlled;
        $this->area_of_trees_planted = (bool) $impactReport->area_of_trees_planted;
        $this->ecological_restoration_management_area = (bool) $impactReport->ecological_restoration_management_area;
        $this->number_of_farmers_managing_land_sustainably = (bool) $impactReport->number_of_farmers_managing_land_sustainably;
        $this->co2_sequestered = (bool) $impactReport->co2_sequestered;
        $this->co2_reduced_emissions = (bool) $impactReport->co2_reduced_emissions;
        $this->number_of_trees_added = (bool) $impactReport->number_of_trees_added;
        $this->people_benefiting = (bool) $impactReport->people_benefiting;
        $this->regulation_of_climate = (bool) $impactReport->regulation_of_climate;
        $this->regulation_of_water_timing_and_flows = (bool) $impactReport->regulation_of_water_timing_and_flows;
        $this->erosion_control = (bool) $impactReport->erosion_control;
        $this->maintenance_of_soil_quality = (bool) $impactReport->maintenance_of_soil_quality;
        $this->pollination = (bool) $impactReport->pollination;
        $this->natural_hazard_mitigation = (bool) $impactReport->natural_hazard_mitigation;
        $this->biodiversity_value = (bool) $impactReport->biodiversity_value;
        $this->nutrient_cycling = (bool) $impactReport->nutrient_cycling;
        // dd($this->natural_hazard_mitigation);

        foreach (ImpactReportTypeEnum::cases() as $impactReportType) {
            $this->datums += [
                $impactReportType->value => [
                    'label' => $impactReportType->label(),
                    'co2_ha' => $impactReport->impactReportData->firstWhere('type', $impactReportType->value)->co2_ha ?? null,
                    'number_of_trees' => $impactReport->impactReportData->firstWhere('type', $impactReportType->value)->number_of_trees ?? null,
                    'number_of_people' => $impactReport->impactReportData->firstWhere('type', $impactReportType->value)->number_of_people ?? null,
                    'basis_of_assumption' => $impactReport->impactReportData->firstWhere('type', $impactReportType->value)->basis_of_assumption ?? '',
                    'years' => $impactReport->impactReportData->firstWhere('type', $impactReportType->value)->years ?? array_fill(1, 10, 0),
                ],
            ];
        }
    }

    private function generateRules()
    {
        foreach (ImpactReportTypeEnum::cases() as $impactReportType) {
            $this->rules += [
                "datums.{$impactReportType->value}.basis_of_assumption" => "required_if:{$impactReportType->value},true",
                "datums.{$impactReportType->value}.years" => [
                    "required_if:{$impactReportType->value},true",
                    'array',
                    function ($attribute, $value, $fail) use ($impactReportType) {
                        if (! $this->{$impactReportType->value}) {
                            return;
                        }

                        if (array_sum($value) !== 100) {
                            $fail('Rate of accural must add up to exactly 100.');
                        }
                    },
                ],
                "datums.{$impactReportType->value}.years.*" => "required_if:{$impactReportType->value},true",
            ];

            $this->messages += [
                "datums.{$impactReportType->value}.basis_of_assumption.required_if" => 'Required.',
                "datums.{$impactReportType->value}.years.required_if" => 'Required.',
                "datums.{$impactReportType->value}.years.array" => 'Must be an array.',
                "datums.{$impactReportType->value}.years.*.required_if" => 'Required.',
            ];

            if ($impactReportType->value == 'number_of_trees_added') {
                $this->rules += [
                    "datums.{$impactReportType->value}.number_of_trees" => "required_if:{$impactReportType->value},true|nullable|numeric",
                ];

                $this->messages += [
                    "datums.{$impactReportType->value}.number_of_trees.required_if" => 'Required.',
                ];
            } elseif ($impactReportType->value == 'people_benefiting') {
                $this->rules += [
                    "datums.{$impactReportType->value}.number_of_people" => "required_if:{$impactReportType->value},true|nullable|numeric",
                ];

                $this->messages += [
                    "datums.{$impactReportType->value}.number_of_people.required_if" => 'Required.',
                ];
            } else {
                $this->rules += [
                    "datums.{$impactReportType->value}.co2_ha" => "required_if:{$impactReportType->value},true|nullable|numeric",
                ];

                $this->messages += [
                    "datums.{$impactReportType->value}.co2_ha.required_if" => 'Required.',
                ];
            }

        }
    }

    public function save(): void
    {
        $this->generateRules();
        // dd($this->rules);
        $data = $this->validate();
        // dd($data);
        unset($data['datums']);

        $this->impactReport->updateOrCreate(['output_id' => $this->output->id], $data);

        // Delete existing records
        $this->impactReport->impactReportData()->delete();

        // Insert new records
        $this->impactReport->impactReportData()->createMany(
            // Collect for easier manipulation
            collect($this->datums)
                ->filter(fn ($impactDatum, $type) => $this->{$type})
                ->map(fn ($impactDatum, $type) => collect($impactDatum)
                    ->except('label')
                    ->merge(['type' => $type, 'impact_report_id' => $this->impactReport->id])
                    ->toArray()
                )
                ->values()
                ->toArray()
        );
    }
}
