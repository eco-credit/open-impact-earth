<?php

namespace App\Livewire;

use LivewireUI\Modal\ModalComponent;

class DeleteModal extends ModalComponent
{
    public string $model;

    public string $id;

    public function render()
    {
        return view('livewire.delete-modal');
    }

    public function delete()
    {
        $model = 'App\Models\\' . $this->model;
        $model = new $model();

        if ($model->destroy($this->id)) {
            session()->flash('success', "Deleted successfully.");
        } else {
            session()->flash('error', "Something went wrong, please try again.");
        }

        return redirect(url()->previous());
    }

    public function resetState()
    {
        $this->model = '';
        $this->id = '';
    }
}
