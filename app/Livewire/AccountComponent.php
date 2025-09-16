<?php

namespace App\Livewire;

use App\Enums\CurrencyEnum;
use App\Models\Organization;
use App\Models\User;
use App\Rules\EnumRule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AccountComponent extends Component
{
    public ?string $currency;

    #[Validate('email')]
    public string $email;

    public string $current_password;

    public string $new_password;

    public string $new_password_confirmation;

    public bool $data_processing = false;

    public bool $data_sharing = false;

    public function mount()
    {
        $user = Auth::user();
        $this->currency = $user->organization->currency ?? null;
        $this->email = $user->email;

        $this->data_processing = (bool) $user->data_processing;
        $this->data_sharing = (bool) $user->data_sharing;
    }

    public function saveCurrency()
    {
        $this->validate([
            'currency' => [
                'required',
                new EnumRule(CurrencyEnum::names()),
            ],
        ]);

        /** @var Organization $organization */
        $organization = Auth::user()->organization;

        $organization->currency = $this->currency;
        $organization->save();

        session()->flash('message', 'Currency updated successfully.');
    }

    public function saveEmail()
    {
        $this->validateOnly('email');

        /** @var User $user */
        $user = Auth::user();

        $user->email = $this->email;
        $user->save();

        session()->flash('message', 'Email updated successfully.');
    }

    public function savePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
            'new_password_confirmation' => 'required|min:8',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (! Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Current password does not match.');

            return;
        }

        if ($this->current_password === $this->new_password) {
            $this->addError('new_password', 'Password is the same as current.');

            return;
        }

        $user->password = Hash::make($this->new_password);
        $user->save();

        $this->current_password = '';
        $this->new_password = '';
        $this->new_password_confirmation = '';

        session()->flash('message', 'Password updated successfully.');
    }

    public function saveGdpr()
    {
        $this->validate([
            'data_processing' => 'boolean',
            'data_sharing' => 'boolean',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'data_processing' => (bool) $this->data_processing,
            'data_sharing' => (bool) $this->data_sharing,
        ]);

        session()->flash('message', 'GDPR preferences updated successfully.');
    }

    public function render()
    {
        return view('livewire.account-component');
    }
}
