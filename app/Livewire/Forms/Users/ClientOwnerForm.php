<?php

namespace App\Livewire\Forms\Users;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ClientOwnerForm extends Form
{
	public ?User $clientOwner;
	
    public ?string $first_name;

    public ?string $last_name;

    public ?string $role;

    public ?string $email;
    
    public ?string $organization_name;

    public ?bool $organization_type;

    public function rules(): array
    {
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,'.$this->clientOwner->id,
            'organization_name' => 'required',
            'organization_type' => 'required',
        ];
    }

    public function setClientOwner(User $clientOwner)
    {
        $this->clientOwner = $clientOwner;
        $this->first_name = $clientOwner->first_name;
        $this->last_name = $clientOwner->last_name;
        $this->email = $clientOwner->email;
        $this->organization_name = $clientOwner->organization?->name;
        $this->organization_type = $clientOwner->organization?->type;
    }

    public function store()
    {
        $this->validate();

        $organization = Organization::create([
            'name' => $this->organization_name,
            'type' => $this->organization_type,
        ]);
    	
        $organization->users()
            ->create($this->only(['first_name', 'last_name', 'email',]) + ['role' => RoleEnum::CLIENT_OWNER,]);
    }

    public function update() 
    {
    	$this->clientOwner->organization()
            ->update([
                'name' => $this->organization_name,
                'type' => $this->organization_type,
            ]);

    	$this->clientOwner->update($this->only(['first_name', 'last_name', 'email',]));
    }
}