<div
    x-data="LivewireUIModal()"
    x-on:close.stop="setShowPropertyTo(false)"
    x-on:keydown.escape.window="closeModalOnEscape()"
    x-show="show"
    x-cloak
    style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent overlay */
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    "
>
    @isset($jsPath)
        <script>{!! file_get_contents($jsPath) !!}</script>
    @endisset
    @isset($cssPath)
        <style>{!! file_get_contents($cssPath) !!}</style>
    @endisset

    <div
        x-show="show"
        role="document"
        class="modal-dialog"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="
            display: none; 
            width: 28em; 
            position: absolute; 
            left: 50%; 
            top: 50%; 
            transform: translate(-50%, -50%);
            overflow-y: auto; 
            overflow-x: hidden;  
            max-height: 95vh;"
    >
    <div class="modal-content bg-white">
        <div class="modal-header is-borderless">
            <button type="button" class="close" aria-label="Close" @click="setShowPropertyTo(false)">
                <span aria-hidden="true" class="close-icon"></span>
            </button>
        </div>

        <div
            x-show="show && showActiveComponent"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-bind:class="modalWidth"
            class="modal-body"
            id="modal-container"
        >
            @forelse($components as $id => $component)
                <div x-show.immediate="activeComponent == '{{ $id }}'" x-ref="{{ $id }}" wire:key="{{ $id }}">
                    @livewire($component['name'], $component['arguments'], key($id))
                </div>
            @empty
            @endforelse
        </div>
    </div>
</div>
</div>
