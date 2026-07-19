<div>
    <h2 class="text-2xl font-bold text-center mb-6">Reset Password</h2>
    
    @if ($status)
        <div class="mb-4 font-medium text-sm text-emerald-600 dark:text-emerald-400">
            {{ $status }}
        </div>
    @endif

    <form wire:submit.prevent="sendResetLink" class="space-y-4">
        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required autofocus />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="sendResetLink">Email Password Reset Link</span>
            <span wire:loading wire:target="sendResetLink">Sending...</span>
        </x-ui.button>
    </form>
</div>