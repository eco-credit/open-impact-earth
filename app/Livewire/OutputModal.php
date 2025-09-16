<?php

namespace App\Livewire;

use App\Livewire\Forms\OutputForm;
use App\Models\Output;
use LivewireUI\Modal\ModalComponent;

class OutputModal extends ModalComponent
{
    const MILESTONE_FORM_DATA = [
        'requirement' => '',
        'time' => '',
    ];

    public OutputForm $form;

    public int $step = 1;

    public array $milestones = [
        self::MILESTONE_FORM_DATA,
    ];

    public function mount(?Output $output)
    {
        $this->form->setOutput($output, $this->milestones);
    }

    public function render()
    {
        return view('livewire.outputs.form');
    }

    public function save()
    {
    	if ($this->form->output->id) {
	    	$this->form->update();
    	} else {
    		$this->form->store();
    	}
        
        session()->flash('success', 'Output and milestones saved successfully.');

        return redirect(url()->previous());
    }

    public function stepOne()
    {
        $this->step = 1;
    }

    public function stepTwo()
    {
        $this->form->validate();

        $this->step = 2;
    }

    public function addMilestone()
    {
        $this->form->milestones[] = self::MILESTONE_FORM_DATA;
    }

    public function resetState()
    {
        $this->form->setOutput(new Output());
        $this->step = 1;
    }
}

