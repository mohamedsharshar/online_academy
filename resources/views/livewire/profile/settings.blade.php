<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10">
    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-medium leading-6 text-slate-900 dark:text-slate-100">Profile Information</h3>
        </x-slot>
        <form wire:submit.prevent="updateProfile" class="space-y-4">
            @if (session()->has('profile_message'))
                <div class="text-emerald-600 text-sm mb-4">{{ session('profile_message') }}</div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-ui.label for="name" value="Name" />
                    <x-ui.input wire:model.defer="name" id="name" type="text" class="w-full mt-1" />
                    <x-ui.input-error for="name" class="mt-2" />
                </div>
                <div>
                    <x-ui.label for="phone" value="Phone" />
                    <x-ui.input wire:model.defer="phone" id="phone" type="text" class="w-full mt-1" />
                    <x-ui.input-error for="phone" class="mt-2" />
                </div>
                <div>
                    <x-ui.label for="timezone" value="Timezone" />
                    <select wire:model.defer="timezone" class="mt-1 block w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="UTC">UTC</option>
                        <option value="America/New_York">Eastern Time</option>
                        <option value="Europe/London">London</option>
                    </select>
                </div>
                <div>
                    <x-ui.label for="language" value="Language" />
                    <select wire:model.defer="language" class="mt-1 block w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="en">English</option>
                        <option value="ar">Arabic</option>
                    </select>
                </div>
            </div>
            
            <div>
                <x-ui.label for="bio" value="Bio" />
                <textarea wire:model.defer="bio" id="bio" class="mt-1 block w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3"></textarea>
            </div>

            <x-ui.button type="submit">Save Profile</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-medium leading-6 text-slate-900 dark:text-slate-100">Update Password</h3>
        </x-slot>
        <form wire:submit.prevent="updatePassword" class="space-y-4">
            @if (session()->has('password_message'))
                <div class="text-emerald-600 text-sm mb-4">{{ session('password_message') }}</div>
            @endif
            
            <div>
                <x-ui.label for="current_password" value="Current Password" />
                <x-ui.input wire:model.defer="current_password" id="current_password" type="password" class="w-full mt-1" />
                <x-ui.input-error for="current_password" class="mt-2" />
            </div>

            <div>
                <x-ui.label for="new_password" value="New Password" />
                <x-ui.input wire:model.defer="password" id="new_password" type="password" class="w-full mt-1" />
                <x-ui.input-error for="password" class="mt-2" />
            </div>

            <div>
                <x-ui.label for="password_confirmation" value="Confirm Password" />
                <x-ui.input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full mt-1" />
            </div>

            <x-ui.button type="submit">Change Password</x-ui.button>
        </form>
    </x-ui.card>
</div>