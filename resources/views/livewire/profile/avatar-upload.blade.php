<div>
    <form wire:submit.prevent="save">
        @if ($photo)
            Photo Preview:
            <img src="{{ $photo->temporaryUrl() }}" class="w-20 h-20 rounded-full mb-4 object-cover">
        @elseif(auth()->user()->avatar)
            <img src="{{ asset(auth()->user()->avatar) }}" class="w-20 h-20 rounded-full mb-4 object-cover">
        @endif

        <input type="file" wire:model="photo">
        <x-ui.input-error for="photo" class="mt-2" />

        <x-ui.button type="submit" class="mt-4">Upload Avatar</x-ui.button>
    </form>
</div>