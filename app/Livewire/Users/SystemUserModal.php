<?php

namespace App\Livewire\Users;

use App\Enums\RoleEnum;
use App\Livewire\Forms\Users\SystemUserForm;
use App\Models\User;
use LivewireUI\Modal\ModalComponent;

class SystemUserModal extends ModalComponent
{
    public SystemUserForm $form;

    public array $roles;

    public function mount(?User $systemUser)
    {
        $this->form->setSystemUser($systemUser);

        $this->roles = RoleEnum::systemUserRoles();

        $this->form->setRoles($this->roles);
    }

    public function render()
    {
        return view('livewire.users.system-users.form');
    }

    public function save()
    {
    	if ($this->form->systemUser->id) {
	    	$this->form->update();
    	} else {
    		$this->form->store();
    	}

        session()->flash('success', 'System User saved successfully.');

        return redirect(url()->previous());
    }

    public function resetState()
    {
        $this->form->setSystemUser(new User());
    }
}

