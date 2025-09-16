<?php

namespace App\Livewire\Forms;

use App\Enums\FundingBasisEnum;
use App\Models\Output;
use App\Rules\EnumRule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class OutputForm extends Form
{
    public ?Output $output;

    #[Validate('required')]
    public ?string $name = '';

    public ?FundingBasisEnum $funding_basis;

    #[Validate('required')]
    public ?string $reference_number = '';

    #[Validate('required')]
    public ?string $location = '';

    #[Validate('required')]
    public ?string $target_sector = '';

    public array $milestones = [];

    public function rules(): array
    {
        return [
            'funding_basis' => [
                'required',
                new EnumRule(FundingBasisEnum::values())
            ]
        ];
    }

    public function setOutput(Output $output, array $milestones = [])
    {
        $this->output = $output;
        $this->name = $output->name;
        $this->funding_basis = $output->funding_basis;
        $this->reference_number = $output->reference_number;
        $this->location = $output->location;
        $this->target_sector = $output->target_sector;
        $this->milestones = $milestones;
    }

    public function store()
    {
        $this->validate();

        $output = auth()->user()
            ->organization
            ->outputs()
            ->create($this->validate() + [
                'created_by' => auth()->user()->id,
                'organization_id' => auth()->user()->organization_id,
            ]);

        foreach($this->milestones as $milestone) {
            if (!$milestone['requirement'] || !$milestone['time']) {
                continue;
            }

            $output->milestones()->create($milestone);
        }
    }

    public function update()
    {
        $this->output->update($this->validate());
    }
}
