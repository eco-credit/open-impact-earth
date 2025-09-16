<?php

namespace App\Livewire;

use LivewireUI\Modal\ModalComponent;

class ImageModal extends ModalComponent
{
    public string $image;

    public function render()
    {
        return view('livewire.image-modal');
    }

    public function resetState()
    {
        $this->image = '';
    }
}
