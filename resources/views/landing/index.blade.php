<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold tracking-tight text-text-base sm:text-5xl">
                Design System Foundation
            </h1>
            <p class="mt-4 max-w-2xl text-xl text-text-muted mx-auto">
                Phase 1 of the Educational Platform.
            </p>
        </div>

        <div class="space-y-16">
            <!-- Typography & Cards -->
            <section>
                <h2 class="text-2xl font-bold mb-6">Cards & Feedback</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-ui.card title="Premium Card" description="Soft shadows and rounded corners.">
                        <p class="text-text-muted">This is the default surface elevated above the base background.</p>
                        <x-slot:footer>
                            <span class="text-sm text-text-muted">Footer area</span>
                            <x-ui.button size="sm">Action</x-ui.button>
                        </x-slot:footer>
                    </x-ui.card>

                    <div class="space-y-4">
                        <x-ui.alert variant="info" title="Information">System is operating normally.</x-ui.alert>
                        <x-ui.alert variant="success" title="Success">Data saved successfully.</x-ui.alert>
                        <x-ui.alert variant="warning" title="Warning">Your subscription is ending soon.</x-ui.alert>
                    </div>
                </div>
            </section>

            <!-- Buttons & Badges -->
            <section>
                <h2 class="text-2xl font-bold mb-6">Buttons & Badges</h2>
                <div class="flex flex-wrap gap-4 items-center mb-6">
                    <x-ui.button variant="primary">Primary Button</x-ui.button>
                    <x-ui.button variant="secondary">Secondary Button</x-ui.button>
                    <x-ui.button variant="danger">Danger Button</x-ui.button>
                    <x-ui.button variant="ghost">Ghost Button</x-ui.button>
                </div>
                <div class="flex flex-wrap gap-4 items-center">
                    <x-ui.badge variant="info">New Course</x-ui.badge>
                    <x-ui.badge variant="success">Completed</x-ui.badge>
                    <x-ui.badge variant="warning">Pending</x-ui.badge>
                    <x-ui.badge variant="danger">Cancelled</x-ui.badge>
                    <x-ui.badge variant="gray">Draft</x-ui.badge>
                </div>
            </section>

            <!-- Forms -->
            <section>
                <h2 class="text-2xl font-bold mb-6">Forms & Inputs</h2>
                <div class="max-w-md space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-text-base mb-1">Email Address</label>
                        <x-ui.input type="email" placeholder="you@example.com" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-base mb-1">Password (Error State)</label>
                        <x-ui.input type="password" error="true" placeholder="••••••••" />
                    </div>
                    <div class="flex items-center gap-2 mt-4">
                        <x-ui.checkbox id="terms" />
                        <label for="terms" class="text-sm text-text-base">I agree to the terms</label>
                    </div>
                </div>
            </section>

            <!-- Loading states -->
            <section>
                <h2 class="text-2xl font-bold mb-6">Loading States</h2>
                <div class="flex flex-wrap gap-4 items-center">
                    <x-ui.spinner size="sm" />
                    <x-ui.spinner size="md" />
                    <x-ui.spinner size="lg" />
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
