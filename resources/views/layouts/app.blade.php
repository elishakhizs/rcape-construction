
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="RCape Construction provides professional fencing, security and construction solutions for residential, commercial and industrial properties.">

    <title>@yield('title', 'RCape Construction | Built with Purpose')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @if (request()->routeIs('services'))
            @vite([
                'resources/css/home.css',
                'resources/css/services.css',
                'resources/js/app.js'
            ])
        @elseif (request()->routeIs('contact'))
            @vite([
                'resources/css/home.css',
                'resources/css/contact.css',
                'resources/js/app.js'
            ])
        @else
            @vite([
                'resources/css/home.css',
                'resources/js/app.js'
            ])
        @endif

    @stack('styles')
</head>

<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')

    <a href="https://wa.me/27836604819"
    class="whatsapp-float"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with us on WhatsApp">

        <span class="whatsapp-label">Chat with us</span>

        <svg viewBox="0 0 32 32" aria-hidden="true">
            <path fill="currentColor"
            d="M16 .5A15.5 15.5 0 0 0 2.6 23.8L.5 31.5l7.9-2.1A15.5 15.5 0 1 0 16 .5zm0 28.3c-2.4 0-4.7-.7-6.7-2l-.5-.3-4.7 1.2 1.2-4.6-.3-.5A12.8 12.8 0 1 1 16 28.8zm7-9.6c-.4-.2-2.3-1.1-2.7-1.2-.4-.1-.6-.2-.9.2-.3.4-1 1.2-1.2 1.4-.2.3-.4.3-.8.1-.4-.2-1.6-.6-3-1.9-1.1-1-1.9-2.2-2.1-2.6-.2-.4 0-.6.2-.8l.6-.7c.2-.2.3-.4.4-.7.1-.3 0-.5 0-.7s-.9-2.1-1.3-2.9c-.3-.7-.7-.6-.9-.6h-.8c-.3 0-.7.1-1 .5s-1.3 1.3-1.3 3.1 1.3 3.6 1.5 3.9c.2.3 2.6 4 6.3 5.5.9.4 1.6.6 2.1.7.9.3 1.7.2 2.3.1.7-.1 2.3-.9 2.6-1.8.3-.9.3-1.6.2-1.8-.1-.2-.4-.3-.8-.5z"/>
        </svg>
    </a>

</body>
</html>
