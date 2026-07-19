<div>
    <h2 class="text-2xl font-bold text-center mb-6">Reset Password</h2>
    
    <form wire:submit.prevent="resetPassword" class="space-y-4">
        <input type="hidden" wire:model="token">

        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required autofocus readonly />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password" value="New Password" />
            <x-ui.input wire:model.defer="password" id="password" type="password" class="w-full mt-1" required />
            <x-ui.input-error for="password" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password_confirmation" value="Confirm New Password" />
            <x-ui.input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full mt-1" required />
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="resetPassword">Reset Password</span>
            <span wire:loading wire:target="resetPassword">Resetting...</span>
        </x-ui.button>
    </form>
</div>