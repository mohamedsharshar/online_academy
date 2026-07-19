<x-marketing-layout>
    <x-slot:seo>
        <x-seo title="{{ ucfirst($page) }} | EduPlatform" />
    </x-slot:seo>

    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4">
        <div class="prose max-w-none" data-aos="fade-up">
            <h1>{{ $page == 'terms' ? 'Terms of Service' : 'Privacy Policy' }}</h1>
            <p>Last updated: {{ date('F j, Y') }}</p>
            <p>This is a placeholder for the {{ $page }} document. Real content will be provided by the legal team.</p>
            <h2>1. Introduction</h2>
            <p>Welcome to EduPlatform. By accessing our website, you agree to these terms.</p>
            <h2>2. User Content</h2>
            <p>You retain all rights to the content you post, but grant us a license to use it.</p>
        </div>
    </div>
</x-marketing-layout>