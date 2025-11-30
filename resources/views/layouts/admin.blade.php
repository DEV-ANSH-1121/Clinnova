<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="{{ get_direction() }}"
    lang="{{ app()->getLocale() }}">

<head>
    <title>{{ $title ?? __('common.dashboard') }} - {{ config('app.name') }}</title>
    <meta charset="utf-8" />
    <meta content="follow, index" name="robots" />
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport" />
    <meta content="" name="description" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Metronic Styles -->
    <link href="{{ asset('assets/vendors/apexcharts/apexcharts.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [dir="rtl"] {
            font-family: 'Cairo', sans-serif;
        }

        [dir="ltr"] {
            font-family: 'Inter', sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="antialiased flex h-full text-base text-foreground bg-background demo1 kt-sidebar-fixed kt-header-fixed">
    <!-- Theme Mode -->
    <script>
        const defaultThemeMode = 'light';
        let themeMode;

        if (document.documentElement) {
            if (localStorage.getItem('kt-theme')) {
                themeMode = localStorage.getItem('kt-theme');
            } else if (document.documentElement.hasAttribute('data-kt-theme-mode')) {
                themeMode = document.documentElement.getAttribute('data-kt-theme-mode');
            } else {
                themeMode = defaultThemeMode;
            }

            if (themeMode === 'system') {
                themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            document.documentElement.classList.add(themeMode);
        }
    </script>
    <!-- End of Theme Mode -->

    <!-- Page -->
    <!-- Main -->
    <div class="flex grow">
        <!-- Sidebar -->
        @include('layouts.partials.admin.sidebar')

        <!-- Wrapper -->
        <div class="kt-wrapper flex grow flex-col">
            <!-- Header -->
            @include('layouts.partials.admin.header')
            <!-- End of Header -->

            <!-- Content -->
            <main class="grow pt-5" id="content" role="content">
                <!-- Container -->
                <div class="kt-container-fixed" id="contentContainer">
                    <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
                        <div class="flex flex-col justify-center gap-2">
                            <h1 class="text-xl font-medium leading-none text-mono">
                                {{ $title ?? __('common.dashboard') }}</h1>
                        </div>
                    </div>
                </div>
                <!-- End of Container -->

                <!-- Container -->
                <div class="kt-container-fixed">
                    {{ $slot }}
                </div>
                <!-- End of Container -->
            </main>
            <!-- End of Content -->

            <!-- Footer -->
            <footer class="kt-footer">
                <!-- Container -->
                <div class="kt-container-fixed">
                    <div class="flex flex-col md:flex-row justify-center md:justify-between items-center gap-3 py-5">
                        <div class="flex order-2 md:order-1 gap-2 font-normal text-sm">
                            <span class="text-secondary-foreground"> {{ date('Y') }}© </span>
                            <a class="text-secondary-foreground hover:text-primary" href="#">
                                {{ config('app.name') }}
                            </a>
                        </div>
                    </div>
                </div>
                <!-- End of Container -->
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Wrapper -->
    </div>
    <!-- End of Main -->
    <!-- End of Page -->

    <!-- Scripts -->
    <script src="{{ asset('assets/js/core.bundle.js') }}"></script>
    <script src="{{ asset('assets/vendors/ktui/ktui.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/widgets/general.js') }}"></script>
    <script src="{{ asset('assets/js/layouts/demo1.js') }}"></script>
    <!-- End of Scripts -->

    <script>
        // Initialize Metronic components
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize menu
            if (typeof KTMenu !== 'undefined') {
                const menuElement = document.querySelector('#sidebar_menu');
                if (menuElement) {
                    KTMenu.getInstance(menuElement) || new KTMenu(menuElement);
                }
            }
        });

        // Reinitialize after Livewire navigation
        document.addEventListener('livewire:navigated', function() {
            setTimeout(function() {
                if (typeof KTMenu !== 'undefined') {
                    const menuElement = document.querySelector('#sidebar_menu');
                    if (menuElement) {
                        KTMenu.getInstance(menuElement) || new KTMenu(menuElement);
                    }
                }
            }, 100);
        });
    </script>

    @stack('scripts')
</body>

</html>
