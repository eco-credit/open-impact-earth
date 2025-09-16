<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\Users\ClientOwnerForm;
use App\Models\Organization;
use App\Models\User;
use LivewireUI\Modal\ModalComponent;

class ClientOwnerModal extends ModalComponent
{
    public ClientOwnerForm $form;

    public function mount(User $clientOwner)
    {
        $this->form->setClientOwner($clientOwner);
    }

    public function render()
    {
        return view('livewire.users.client-owners.form');
    }

    public function save()
    {
        if ($this->form->clientOwner->id) {
            $message = 'updated';
            $this->form->update();
        } else {
            $message = 'saved';
            $this->form->store();
        }

        session()->flash('success', "Client Owner {$message} successfully.");
        
        return redirect(url()->previous());
    }
}