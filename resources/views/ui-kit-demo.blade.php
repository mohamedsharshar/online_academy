<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-2xl text-text-base leading-tight">
            {{ __('Design System & UI Kit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
            
            <!-- Typography & Colors -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Typography & Colors</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <h1 class="text-4xl font-display font-bold text-text-base">Display Heading (H1)</h1>
                        <h2 class="text-3xl font-display font-semibold text-text-base">Heading 2 (H2)</h2>
                        <h3 class="text-2xl font-display font-medium text-text-base">Heading 3 (H3)</h3>
                        <p class="text-base text-text-base">Regular body text. This demonstrates the Inter font stack which is highly legible and minimal.</p>
                        <p class="text-sm text-text-muted">Muted caption text for secondary information.</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="h-16 rounded-xl bg-primary-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Primary</div>
                        <div class="h-16 rounded-xl bg-secondary-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Secondary</div>
                        <div class="h-16 rounded-xl bg-accent-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Accent</div>
                        <div class="h-16 rounded-xl bg-success-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Success</div>
                        <div class="h-16 rounded-xl bg-danger-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Danger</div>
                        <div class="h-16 rounded-xl bg-warning-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Warning</div>
                        <div class="h-16 rounded-xl bg-info-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Info</div>
                        <div class="h-16 rounded-xl bg-neutral-500 shadow-sm flex items-center justify-center text-white text-xs font-medium">Neutral</div>
                    </div>
                </div>
            </section>

            <!-- Buttons -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Buttons</h3>
                </div>
                <div class="flex flex-wrap gap-4 items-center">
                    <x-ui.button variant="primary">Primary Button</x-ui.button>
                    <x-ui.button variant="secondary">Secondary Button</x-ui.button>
                    <x-ui.button variant="outline">Outline Button</x-ui.button>
                    <x-ui.button variant="ghost">Ghost Button</x-ui.button>
                    <x-ui.button variant="danger">Danger Button</x-ui.button>
                    <x-ui.button variant="success">Success Button</x-ui.button>
                </div>
                <div class="flex flex-wrap gap-4 items-center mt-4">
                    <x-ui.button size="sm">Small</x-ui.button>
                    <x-ui.button size="md">Medium</x-ui.button>
                    <x-ui.button size="lg">Large Button</x-ui.button>
                    <x-ui.button size="icon" variant="outline"><i data-lucide="bell" class="w-5 h-5"></i></x-ui.button>
                    <x-ui.button loading="true">Loading</x-ui.button>
                    <x-ui.button disabled="true">Disabled</x-ui.button>
                </div>
            </section>

            <!-- Inputs & Forms -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Form Controls</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-text-base mb-2">Standard Input</label>
                        <x-ui.input placeholder="Enter your email..." />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-base mb-2">With Icon</label>
                        <x-ui.input icon="mail" placeholder="Email address" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-base mb-2">Error State</label>
                        <x-ui.input error="This field is required." placeholder="Invalid input" value="wrong value" />
                    </div>
                </div>
            </section>

            <!-- Badges -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Badges & Tags</h3>
                </div>
                <div class="flex flex-wrap gap-4 items-center">
                    <x-ui.badge variant="primary">New Feature</x-ui.badge>
                    <x-ui.badge variant="secondary">Draft</x-ui.badge>
                    <x-ui.badge variant="success">Published</x-ui.badge>
                    <x-ui.badge variant="danger">Deleted</x-ui.badge>
                    <x-ui.badge variant="warning">Pending Review</x-ui.badge>
                    <x-ui.badge variant="outline">Label</x-ui.badge>
                    <x-ui.badge variant="neutral">Archived</x-ui.badge>
                </div>
            </section>

            <!-- Cards -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Cards & Glassmorphism</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-ui.card hover="true" class="p-6">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 bg-primary-50 dark:bg-primary-900/30 rounded-xl text-primary-600 dark:text-primary-400">
                                <i data-lucide="book-open" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-text-base">Course Material</h4>
                                <p class="text-sm text-text-muted">Explore the latest advanced topics.</p>
                            </div>
                        </div>
                    </x-ui.card>
                    
                    <!-- Simulating a background behind the glass card -->
                    <div class="relative p-6 rounded-2xl bg-gradient-to-br from-primary-500 to-secondary-500 overflow-hidden">
                        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                        <x-ui.card glass="true" hover="true" class="relative z-10 p-6">
                            <h4 class="text-lg font-semibold text-text-base">Glassmorphism Card</h4>
                            <p class="text-sm text-text-muted mt-2">Beautiful frosted glass effect over complex backgrounds.</p>
                            <div class="mt-4">
                                <x-ui.button variant="primary" size="sm">Action</x-ui.button>
                            </div>
                        </x-ui.card>
                    </div>
                </div>
            </section>

            <!-- Empty States -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Empty States</h3>
                </div>
                <x-ui.empty-state 
                    icon="inbox" 
                    title="No messages yet" 
                    description="When you receive messages from students or teachers, they will appear here."
                >
                    <x-slot name="action">
                        <x-ui.button variant="outline">Compose Message</x-ui.button>
                    </x-slot>
                </x-ui.empty-state>
            </section>

            <!-- Toasts -->
            <section class="space-y-6" data-aos="fade-up">
                <div class="border-b border-border-base pb-4">
                    <h3 class="text-xl font-display font-medium text-text-base">Toasts & Notifications</h3>
                </div>
                <div x-data>
                    <x-ui.button @click="$dispatch('notify', { message: 'Settings saved successfully!', type: 'success' })" variant="success">Success Toast</x-ui.button>
                    <x-ui.button @click="$dispatch('notify', { message: 'Failed to process payment.', type: 'error' })" variant="danger" class="ml-2">Error Toast</x-ui.button>
                </div>
            </section>
        </div>
    </div>
    
    <!-- Render the toast container -->
    <x-ui.toast />
</x-app-layout>
