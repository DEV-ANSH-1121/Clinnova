<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ get_direction() }}" data-kt-theme="light" data-kt-theme-mode="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ $title ?? __('common.dashboard') }} - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-width: 250px;
        }

        [dir="rtl"] {
            font-family: 'Cairo', sans-serif;
        }

        [dir="ltr"] {
            font-family: 'Inter', sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="antialiased flex h-full text-base text-foreground bg-background" dir="{{ get_direction() }}">
    {{ $slot }}

    @stack('scripts')

    <script>
        // Update direction on language change
        document.addEventListener('livewire:init', () => {
            Livewire.on('language-changed', (event) => {
                document.documentElement.setAttribute('dir', event.lang === 'ar' ? 'rtl' : 'ltr');
                document.documentElement.setAttribute('lang', event.lang);
            });
        });
    </script>
</body>

</html>
