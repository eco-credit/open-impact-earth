<?php

namespace App\Livewire\Users;

use App\Models\User;
use LivewireUI\Modal\ModalComponent;

class SuspendSystemUserModal extends ModalComponent
{
    public ?User $systemUser;

    public function mount(User $systemUser)
    {
        $this->systemUser = $systemUser;
    }

    public function render()
    {
        return view('livewire.users.system-users.suspend-user-modal');
    }

    public function updateSuspendedValue()
    {
        $this->systemUser->suspended = !$this->systemUser->suspended;
        $this->systemUser->save();

        return redirect(url()->previous());
    }

    public function resetState()
    {
        $this->systemUser = null;
    }
}
