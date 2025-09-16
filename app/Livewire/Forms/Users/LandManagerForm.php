<?php

namespace App\Livewire\Forms\Users;

use App\Enums\RoleEnum;
use App\Models\User;
use Livewire\Form;

class LandManagerForm extends Form
{
	public ?User $landManager;

	public ?int $outputId;

    public ?int $field_officer_id;

    public ?string $first_name;

    public ?string $last_name;

    public ?string $unique_identifier;

    public ?string $email;

    public ?string $group;

    public ?string $product;

    public function rules(): array
    {
        return [
            'field_officer_id' => 'required|exists:users,id',
            'first_name' => 'required',
            'last_name' => 'required',
            'unique_identifier' => 'required|unique:users,unique_identifier,'.$this->landManager->id,
            'email' => 'nullable|email|unique:users,email,'.$this->landManager->id,
        ];
    }

    public function setLandManager(User $landManager)
    {
        $this->landManager = $landManager;
        $this->field_officer_id = $landManager->field_officer_id;
        $this->first_name = $landManager->first_name;
        $this->last_name = $landManager->last_name;
        $this->unique_identifier = $landManager->unique_identifier;
        $this->email = $landManager->email;
        $this->group = $landManager->group;
        $this->product = $landManager->product;
    }

    public function setOutputId(?int $outputId)
    {
        $this->outputId = $outputId;
    }

    public function store()
    {
    	User::create($this->validate() + ['output_id' => $this->outputId, 'role' => RoleEnum::LAND_MANAGER]);
    }

    public function update()
    {
    	$this->landManager->update($this->validate());
    }
}