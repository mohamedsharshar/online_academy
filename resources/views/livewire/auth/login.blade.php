<div>
    <h2 class="text-2xl font-bold text-center mb-6">Welcome Back</h2>
    
    <form wire:submit.prevent="login" class="space-y-4">
        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required autofocus />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <div>
            <div class="flex justify-between items-center mt-1">
                <x-ui.label for="password" value="Password" />
                <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Forgot password?</a>
            </div>
            <x-ui.input wire:model.defer="password" id="password" type="password" class="w-full mt-1" required />
            <x-ui.input-error for="password" class="mt-2" />
        </div>

        <div class="flex items-center">
            <input wire:model.defer="remember" id="remember" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-700">
            <label for="remember" class="ml-2 text-sm text-slate-600 dark:text-slate-400">Remember me</label>
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="login">Sign In</span>
            <span wire:loading wire:target="login">Signing in...</span>
        </x-ui.button>
    </form>
    
    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        Don't have an account? <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Sign up</a>
    </p>
</div>