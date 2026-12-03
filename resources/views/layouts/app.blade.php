<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rise Community — Grow Together, Rise Beyond Limits')</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-rise.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ Storage::url('rise-community/logo/rise-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="rise-org-canvas text-[#101828] antialiased overflow-x-clip">
    @include('layouts.navbar')

    <main id="swup" class="transition-fade">
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
