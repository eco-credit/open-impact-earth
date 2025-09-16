<?php

namespace App\Livewire\Forms;

use App\Livewire\FlashComponent;
use App\Models\Organization;
use Livewire\Attributes\Validate;
use Livewire\Component;

class UpdateOrganizationForm extends Component
{
    public Organization $organization;

    #[Validate('required|min:5')]
    public $name = '';

    public $address = '';

    public $email = '';

    public $phone = '';

    public function mount(Organization $organization)
    {
        $this->organization = $organization;

        $this->name = $organization->name;
        $this->address = $organization->address;
        $this->email = $organization->email;
        $this->phone = $organization->phone;
    }

    public function update()
    {
        $this->validate();

        $this->organization->update([
            'name' => $this->name,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);
        
        $this->dispatch('flash', ['type' => 'success', 'message' => 'Organisation updates successfully.'])->to(FlashComponent::class);

    }

    public function render()
    {
        return view('livewire.organizations.update');
    }
}
