<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use LivewireUI\Modal\ModalComponent;

class ChangeFieldOfficerModal extends ModalComponent
{
	public Collection $fieldOfficers;

	public User $landManager;

	public ?int $fieldOfficerId;

	public function mount(User $landManager): void
	{
		$this->landManager = $landManager;
		$this->fieldOfficers = auth()->user()->organization->fieldOfficers()->orderBy('first_name')->get();
		$this->fieldOfficerId = $this->landManager->field_officer_id;
	}

	public function render()
	{
		return view('livewire.users.land_managers.change-field-officer-modal');
	}

	public function updateFieldOfficer()
	{
		$this->landManager->field_officer_id = $this->fieldOfficerId;
		$this->landManager->save();

		session()->flash('success', 'Field Officer updated successfully.');

		return $this->redirect(url()->previous());
	}

 	function resetState(): void
 	{
 		$this->fieldOfficerId = null;
 	}
}