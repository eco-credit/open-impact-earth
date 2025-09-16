<?php

namespace App\Livewire;

use App\Enums\MapTypeEnum;
use App\Models\Milestone;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class MapComponent extends Component
{
    public $outputs = [];

    public ?User $landManager;

    public ?Milestone $milestone;

    public $landAreas;

    public int $zoom = 2;

    public float $latitude = 9.075783;

    public float $longitude = 22.453596;

    public $legend = [];

    public bool $edit = false;

    protected $listeners = [
        'refresh' => 'setUp',
    ];

    public function render()
    {
        $this->setUp();

        $this->generateLegend();

        return view('livewire.map-component');
    }

    public function generateLegend()
    {
        foreach ($this->landAreas as $landArea) {
            if ($landArea['tenure'] === MapTypeEnum::NONE->value) {
                continue;
            }

            $this->legend[$landArea['tenure']] = $landArea['colour'];
        }
    }

    public function setUp()
    {
        $this->landAreas = collect(); // Initialize the collection

        if ($this->outputs) {
            $landAreas = $this->getLandAreasFromOutputs();
        } else {
            $landAreas = $this->landManager->landAreas()->first() ? [$this->landManager->landAreas()->first()] : [];
        }

        foreach ($landAreas as $landArea) {
            $centre = $landArea->centre;

            $this->landAreas[] = [
                'id' => $landArea->id,
                'name' => $centre->name,
                'size' => $landArea->size,
                'latitude' => $centre->latitude,
                'longitude' => $centre->longitude,
                'type' => $centre->type,
                'tenure' => $centre->tenure,
                'value' => $landArea->value,
                'colour' => MapTypeEnum::getColourForMap($centre->tenure),
            ];
        }

        $this->landAreas = $this->landAreas->toArray();

        if ($this->landAreas) {
            $this->zoom = 15;
            $this->latitude = $this->landAreas[0]['latitude'];
            $this->longitude = $this->landAreas[0]['longitude'];
        }
    }

    private function getLandAreasFromOutputs()
    {
        $landAreas = collect([]);

        foreach ($this->outputs as $output) {
            if ($outputLandAreas = $output->landAreas) {
                $landAreas = $landAreas->merge($outputLandAreas);
            }
        }

        return $landAreas;
    }
}
