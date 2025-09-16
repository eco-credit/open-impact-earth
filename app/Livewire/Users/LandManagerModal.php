<?php

namespace App\Livewire\Users;

use App\Enums\RoleEnum;
use App\Livewire\Forms\Users\LandManagerForm;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use LivewireUI\Modal\ModalComponent;

class LandManagerModal extends ModalComponent
{
    public LandManagerForm $form;

    public ?int $outputId;

    public Collection $fieldOfficers;

    public function mount(User $landManager, int $outputId)
    {
        $this->form->setLandManager($landManager);

        $this->form->setOutputId($outputId);
        
        $this->fieldOfficers = User::where([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => auth()->user()->organization_id])
        ->get();
    }

    public function render()
    {
        return view('livewire.users.land_managers.form');
    }

    public function save()
    {
    	if ($this->form->landManager->id) {
            $message = 'updated';
	    	$this->form->update();
    	} else {
            $message = 'saved';
    		$this->form->store();
    	}

        session()->flash('success', "Land Manager {$message} successfully.");
        
        return redirect(url()->previous());
    }

    public function resetState()
    {
        $this->form->setLandManager(new User());
    }
}

