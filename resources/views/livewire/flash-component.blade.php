<div>
    @php
        // We need to session check for backwards compatibility with non-livewire pages
    @endphp
    @if($type === 'error' || session('error'))
        <div class="alert-body">
            <div class="alert alert-danger my-4">
                <button type="button" class="close" wire:click='dismiss'>×</button>
                {{ $message }}
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if($type === 'success' || session('success'))
        <div class="alert-body">
            <div class="alert alert-success alert-block my-4">
                <button type="button" class="close" wire:click='dismiss'>×</button>
                {{ $message }}
                {{ session('success') }}
            </div>
        </div>
    @endif
</div>