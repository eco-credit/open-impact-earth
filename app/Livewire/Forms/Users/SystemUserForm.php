<?php

namespace App\Livewire\Forms\Users;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Form;

class SystemUserForm extends Form
{
	public ?User $systemUser;

	public array $roles;

    public ?string $first_name;

    public ?string $last_name;

    public ?string $role;

    public ?string $email;

    public function rules(): array
    {
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'role' => 'required|in:' . implode(',', $this->roles),
            'email' => 'required|email|unique:users,email,'.$this->systemUser->id,
        ];
    }

    public function setSystemUser(User $systemUser)
    {
        $this->systemUser = $systemUser;
        $this->first_name = $systemUser->first_name;
        $this->last_name = $systemUser->last_name;
        $this->email = $systemUser->email;
        $this->role = $systemUser->role?->value;
    }

    public function setRoles($roles)
    {
    	$this->roles = $roles;
    }

    public function store()
    {
    	User::create($this->validate() + ['organization_id' => auth()->user()->organization->id]);
    }

    public function update()
    {
    	$this->systemUser->update($this->validate());
    }
}