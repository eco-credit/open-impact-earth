<?php

namespace App\Livewire;

use Livewire\Component;

class FlashComponent extends Component
{
    public string $message;
    public string $type;

    protected $listeners = ['flash'];

    public function flash(array $data): void
    {
        $this->type = $data['type'];
        $this->message = $data['message'];
    }

    public function dismiss(): void 
    {
        $this->type = '';
        $this->message = '';
    }

    public function render()
    {
        return view('livewire.flash-component');
    }
}