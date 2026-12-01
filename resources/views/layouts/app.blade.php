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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Eventbrightos Custom Stylesheet -->
    <link href="{{ asset('css/eventbrightos.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="eb-body">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Floating WhatsApp Quick-Contact Button --}}
    <a href="https://wa.me/15552348910?text=Hello%20Eventbrightos%2C%20I%20would%20like%20to%20inquire%20about%20planning%20an%20event."
       class="eb-whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with Eventbrightos on WhatsApp"
       title="Chat on WhatsApp">
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Eventbrightos Interactive Scripts -->
    <script src="{{ asset('js/eventbrightos.js') }}"></script>
    @stack('scripts')
</body>
</html>
