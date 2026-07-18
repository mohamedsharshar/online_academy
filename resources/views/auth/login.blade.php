<x-guest-layout>
    <x-ui.card title="Sign in to your account" description="Welcome back to the Educational Platform.">
        <form class="space-y-6" action="#" method="POST">
            <div>
                <label for="email" class="block text-sm font-medium text-text-base">Email address</label>
                <div class="mt-2">
                    <x-ui.input id="email" name="email" type="email" autocomplete="email" required />
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium text-text-base">Password</label>
                    <div class="text-sm">
                        <a href="#" class="font-semibold text-primary-600 hover:text-primary-500">Forgot password?</a>
                    </div>
                </div>
                <div class="mt-2">
                    <x-ui.input id="password" name="password" type="password" autocomplete="current-password" required />
                </div>
            </div>

            <div class="flex items-center gap-2">
                <x-ui.checkbox id="remember" name="remember" />
                <label for="remember" class="text-sm text-text-base">Remember me</label>
            </div>

            <div>
                <x-ui.button type="submit" class="w-full">Sign in</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-guest-layout>
