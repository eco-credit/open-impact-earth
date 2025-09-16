<?php

namespace App\Livewire;

use App\Services\UploadDataService;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use LivewireUI\Modal\ModalComponent;

class UploadDataModal extends ModalComponent
{
    use WithFileUploads;

    #[Validate('required|mimes:csv,zip')]
    public ?TemporaryUploadedFile $file = null;

    private UploadDataService $uploadDataService;

    public function boot(UploadDataService $uploadDataService)
    {
        $this->uploadDataService = $uploadDataService;
    }

    public function render()
    {
        return view('livewire.upload-data-modal');
    }

    public function save()
    {
        $this->validate();

        $path = $this->file->getPath();

        $fileName = $this->file->getFilename();

        $this->uploadDataService->execute($path, $fileName);

        session()->flash('success', 'Data uploaded successfully.');

        return redirect(url()->previous());
    }

    public function resetState()
    {
        $this->file = null;
    }
}
