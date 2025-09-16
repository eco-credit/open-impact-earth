<div>
    <div class="modal-body-image-wrapper mb-5">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title mb-2">
            Upload CSV or Zip File
        </h5>
        <form wire:submit.prevent="save">

            <div x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
                x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-cancel="uploading = false"
                x-on:livewire-upload-error="uploading = false"
                x-on:livewire-upload-progress="progress = $event.detail.progress">
                <div id="step1" class="step-content">
                    <div class="file-upload-wrapper d-flex justify-content-center py-3 px-5">
                        <div class="form-group ">
                            <label for="file" class="control-label">Drag files here or browse</label>
                            <div>
                                <input class="form-control filestyle" data-buttonbefore="true"{{--  multiple="" --}}
                                    id="file" type="file" wire:model.blur="file">
                            </div>
                            <div>
                                @error('file')
                                    <span class="help-block text-danger">{{ $message }}</span>
                                @enderror
                                <div x-show="uploading">
                                    <progress max="100" x-bind:value="progress"></progress>
                                </div>
                                <div wire:loading wire:target="file">Uploading...</div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="form-row justify-content-center is-modal-foot">
                    <a href="javascript:void(0)" :class="uploading ? 'btn btn-light' : 'btn btn-primary'"
                        :disabled="uploading" wire:click="save">
                        Upload
                    </a>
                    <a class="btn btn-light" @click.prevent="$dispatch(setShowPropertyTo(false))">Close</a>
                </div>
        </form>
    </div>
</div>
