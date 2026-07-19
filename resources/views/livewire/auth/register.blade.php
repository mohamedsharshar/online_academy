<div>
    <h2 class="text-2xl font-bold text-center mb-6">Create an Account</h2>
    
    <form wire:submit.prevent="register" class="space-y-4">
        <div>
            <x-ui.label for="name" value="Full Name" />
            <x-ui.input wire:model.defer="name" id="name" type="text" class="w-full mt-1" required autofocus />
            <x-ui.input-error for="name" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password" value="Password" />
            <x-ui.input wire:model.defer="password" id="password" type="password" class="w-full mt-1" required />
            <x-ui.input-error for="password" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password_confirmation" value="Confirm Password" />
            <x-ui.input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full mt-1" required />
        </div>

        <div class="flex items-center">
            <input wire:model.defer="terms" id="terms" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-700" required>
            <label for="terms" class="ml-2 text-sm text-slate-600 dark:text-slate-400">I agree to the Terms and Privacy Policy</label>
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="register">Sign Up</span>
            <span wire:loading wire:target="register">Creating Account...</span>
        </x-ui.button>
    </form>
    
    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        Already have an account? <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Sign in</a>
    </p>
</div>