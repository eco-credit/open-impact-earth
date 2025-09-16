<div>
    <div class="modal-body-image-wrapper mb-5">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title mb-2">
            Upload Images
        </h5>
        <form wire:submit.prevent="save">
            <ul class="progressbar-steps">
                <li @if($step === 1) class="is-active" @endif>
                    <a href="javascript:void(0)" data-step="1" class="step" wire:click="stepOne">1</a>
                </li>
                <li @if($step === 2) class="is-active" @endif>
                    <a href="javascript:void(0)" data-step="2" wire:click="stepTwo">2</a>
                </li>
            </ul>
            @if($step === 1)
                <div
                    x-data="{ uploading: false, progress: 0 }"
                    x-on:livewire-upload-start="uploading = true"
                    x-on:livewire-upload-finish="uploading = false"
                    x-on:livewire-upload-cancel="uploading = false"
                    x-on:livewire-upload-error="uploading = false"
                    x-on:livewire-upload-progress="progress = $event.detail.progress"
                >
                <div id="step1" class="step-content">
                    <div class="file-upload-wrapper d-flex justify-content-center py-3 px-5">
                        <div class="form-group ">
                            <label for="files" class="control-label">Drag files here or browse</label>
                            <div>
                                <input class="form-control filestyle" data-buttonbefore="true" multiple="" id="files" type="file" wire:model="files">
                            </div>
                            <div>
                                @error('files')
                                    <span class="help-block text-danger">{{ $message }}</span>
                                @enderror
                                <div x-show="uploading">
                                    <progress max="100" x-bind:value="progress"></progress>
                                </div>
                                <div wire:loading wire:target="files">Uploading...</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($step === 2)
                <div id="step2" class="step-content py-5 px-5 mb-2">
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <div class="radio-wrapper">
                                @foreach(\App\Enums\MilestoneFileTypeEnum::values() as $value)
                                    <div class="form-check form-check mb-2">
                                        <div class="radio">
                                            <input id="{{ $value }}" name="type" type="radio" value="{{ $value }}">
                                            <label for="{{ $value }}" class="radio-label">{{ $value }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="form-row justify-content-center is-modal-foot">
                @if ($step === 1)
                    <a href="javascript:void(0)"
                        :class="uploading ? 'btn btn-light' : 'btn btn-primary'"
                        :disabled="uploading"
                        wire:click="stepTwo"
                    >
                       Next Step
                    </a>
                @else
                    <input class="btn btn-primary" type="submit" value="Upload Files">
                @endif
                <a class="btn btn-light" @click.prevent="$dispatch(setShowPropertyTo(false))">Close</a>
            </div>
        </form>
   </div>
</div>
