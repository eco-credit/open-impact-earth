<?php

namespace App\Livewire;

use App\Models\MilestoneFile;
use Illuminate\Support\Facades\Request;
use Livewire\WithFileUploads;
use LivewireUI\Modal\ModalComponent;

class UploadImageModal extends ModalComponent
{
    use WithFileUploads;

    public int $milestoneId;

    public int $landManagerId;

    public array $files = [];

    public int $step = 1;

    public function render()
    {
        return view('livewire.upload-image-modal');
    }

    public function stepTwo()
    {
        $this->validate([
            'files' => 'required',
        ]);

        $this->step = 2;
    }

    public function save()
    {
        foreach ($this->files as $file) {
            $path = $file->store('public/'.$this->landManagerId.'/photos');

            //TODO: Why do we need to do this?
            $path = str_replace('public', 'storage', $path);

            MilestoneFile::create([
                'milestone_id' => $this->milestoneId,
                'land_manager_id' => $this->landManagerId,
                'file' => $path,
                'file_name' => $file->getClientOriginalName(),
            ]);
        }

        $this->dispatch('refresh')->to(MilestoneDisplayComponent::class);

        $this->closeModal();
    }

    public function resetState()
    {
    }
}
