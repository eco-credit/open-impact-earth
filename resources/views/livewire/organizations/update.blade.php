<div class="row justify-content-center mb-4">
    <div class="col-md-12 is-paddingless-form">
        <div class="card py-4 px-4 is-showcase">
            <div class="card-body">
                <h4 class="card-title is-primary mb-5">Data Privacy Tools</h4>
                <div class="row align-items-center">
                    <div class="col-lg-3 col-6">
                        <div class="form-group"><label for="last_name" class="is-fixed-height">
                                Client Name (organisation using the tool)
                            </label>
                            <div class="input-group">
                                <input wire:model="name" required="required" placeholder="Enter here" id="name" name="name" type="text" class="form-control is-borderless">
                                <span class="bar"></span>
                            </div>
                            @error('name')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="form-group"><label for="client_email" class="is-fixed-height">
                                Client Address (address of organisation)
                            </label>
                            <div class="input-group">
                                <input wire:model="address" required="required" placeholder="Enter here" id="address" name="address" type="text" class="form-control is-borderless"> 
                                <span class="bar"></span>
                            </div>
                            @error('address')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="form-group"><label for="client_email" class="is-fixed-height">
                                Client Email (email address where land managers can
                                contact your organisation)
                            </label>
                            <div class="input-group">
                                <input wire:model="email" required="required" placeholder="Enter here" id="email" name="email" type="text" class="form-control is-borderless"> 
                                <span class="bar"></span>
                            </div>
                            @error('email')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="form-group"><label for="client_email" class="is-fixed-height">
                                Client Phone Number (number where land managers can contact your organisation)
                            </label>
                            <div class="input-group">
                                <input wire:model="phone" required="required" placeholder="Enter here" id="phone" name="phone" type="text" class="form-control is-borderless"> 
                                <span class="bar"></span>
                            </div>
                        </div>
                        @error('phone')
                            <span class="help-block text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row justify-content-flex-end px-3">
                <div class="col-md-3 text-right ml-auto">
                    <input wire:click="update()" type="submit" value="Save Changes" class="btn btn-primary ml-auto">
                </div>
            </div>
        </div>
    </div>
</div>