<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Eventbrightos — Bespoke Event Planning & Design')</title>
    <meta name="description" content="@yield('meta_description', 'Turning your ideas into memorable experiences. Bespoke weddings, corporate gatherings, and milestone celebrations crafted with precision and warmth.')">

    <!-- Google Fonts: Playfair Display (Editorial Serif) & Plus Jakarta Sans (Clean Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://www.youtube.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Local Bootstrap 5.3 CSS & Bootstrap Icons (No external CDN dependency) -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">

    <!-- Eventbrightos Custom Stylesheet -->
    <link href="{{ asset('css/eventbrightos.css') }}" rel="stylesheet">

    {{-- LocalBusiness SEO Structured Data --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'EventPlanner',
            'name' => config('eventbrightos.name'),
            'url' => url('/'),
            'telephone' => config('eventbrightos.phone'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Gilgit',
                'addressRegion' => 'Gilgit-Baltistan',
                'addressCountry' => 'PK',
            ],
            'sameAs' => [
                config('eventbrightos.facebook_url'),
                config('eventbrightos.youtube_url'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @stack('styles')
</head>
<body class="eb-body">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @if (config('eventbrightos.whatsapp_enabled') && config('eventbrightos.whatsapp_number'))
        <a href="https://wa.me/{{ config('eventbrightos.whatsapp_number') }}?text={{ rawurlencode('Assalam-o-Alaikum Eventbrightos, I would like to inquire about planning an event.') }}"
           class="eb-whatsapp-float"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat with Eventbrightos on WhatsApp"
           title="Chat on WhatsApp">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>
    @endif

    <!-- Local Bootstrap 5.3 JS Bundle -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Eventbrightos Interactive Scripts -->
    <script src="{{ asset('js/eventbrightos.js') }}"></script>
    @stack('scripts')
</body>
</html>
