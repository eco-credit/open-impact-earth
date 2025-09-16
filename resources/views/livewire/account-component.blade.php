<div class="container-fluid">
    <div class="col-md-12">
        <div class="card">
            <div class="row">
                <div class="col-12">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title is-primary mb-5">Edit Account</h5>

                                @if (session()->has('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
                                @endif

                                @if (session()->has('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                <form wire:submit.prevent="saveCurrency">
                                    <div class="form-row is-full-width mb-3">
                                        <div class="form-group">
                                            <label for="currency" class="is-marginless">
                                                Change Organisation Currency
                                            </label>
                                            <div class="input-group">
                                                <select wire:model="currency" id="currency" name="currency"
                                                    class="form-control is-borderless">
                                                    @foreach (\App\Enums\CurrencyEnum::array() as $name => $currency)
                                                        <option value="{{ $currency }}">
                                                            {{ $name }} ({{ $currency }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="bar"></span>
                                                @error('currency')
                                                    <span class="help-block text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div>
                                            <button type="submit" class="btn btn-primary">Change Currency</button>
                                        </div>
                                    </div>
                                </form>

                                <form wire:submit.prevent="saveEmail">
                                    <div class="form-group">
                                        <label for="email" class="control-label">Update Email Address</label>
                                        <div>
                                            <input wire:model="email" id="email" name="email" type="text"
                                                class="form-control">
                                            @error('email')
                                                <span class="help-block text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div>
                                            <button type="submit" class="btn btn-primary">Update Email Address</button>
                                        </div>
                                    </div>
                                </form>

                                <form wire:submit.prevent="savePassword">
                                    <label>Change Password</label>
                                    <div class="form-group">
                                        <label for="current_password" class="control-label">Current Password</label>
                                        <div>
                                            <input wire:model="current_password" id="current_password"
                                                name="current_password" type="password" class="form-control">
                                            @error('current_password')
                                                <span class="help-block text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="new_password" class="control-label">New Password</label>
                                        <div>
                                            <input wire:model="new_password" id="new_password" name="new_password"
                                                type="password" class="form-control">
                                            @error('new_password')
                                                <span class="help-block text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="new_password_confirmation" class="control-label">Confirm New
                                            Password</label>
                                        <div>
                                            <input wire:model="new_password_confirmation" id="new_password_confirm"
                                                name="new_password_confirmation" type="password" class="form-control">
                                            @error('new_password_confirmation')
                                                <span class="help-block text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div>
                                            <button type="submit" class="btn btn-primary">Change Password</button>
                                        </div>
                                    </div>
                                </form>

                                <form wire:submit.prevent="saveGdpr" class="mt-4">
                                    <label>GDPR Preferences</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="data_processing"
                                            wire:model="data_processing">
                                        <label class="form-check-label" for="data_processing">
                                            Allow data processing for service delivery
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="data_sharing"
                                            wire:model="data_sharing">
                                        <label class="form-check-label" for="data_sharing">
                                            Allow data sharing with trusted partners
                                        </label>
                                    </div>
                                    <div class="form-group mt-3">
                                        <button type="submit" class="btn btn-primary">Save GDPR Preferences</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
