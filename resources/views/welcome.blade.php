<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ get_direction() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Welcome') }} - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.comcss2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [dir="rtl"] {
            font-family: 'Cairo', sans-serif;
        }

        [dir="ltr"] {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div class="text-2xl font-bold text-blue-600">{{ config('app.name') }}</div>

                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl font-bold mb-4">Welcome to {{ config('app.name') }} Clinic</h1>
                <p class="text-xl mb-8">{{ __('Your trusted partner for dental health and wellness') }}</p>
                <div class="flex justify-center gap-4">
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-gray-100">
                        {{ __('Book Appointment') }}
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center mb-12">{{ __('Our Services') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <div class="text-4xl mb-4">🦷</div>
                        <h3 class="text-xl font-semibold mb-2">{{ __('General Dentistry') }}</h3>
                        <p class="text-gray-600">{{ __('Comprehensive dental care for the whole family') }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <div class="text-4xl mb-4">✨</div>
                        <h3 class="text-xl font-semibold mb-2">{{ __('Cosmetic Dentistry') }}</h3>
                        <p class="text-gray-600">{{ __('Enhance your smile with our cosmetic treatments') }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <div class="text-4xl mb-4">🦴</div>
                        <h3 class="text-xl font-semibold mb-2">{{ __('Orthodontics') }}</h3>
                        <p class="text-gray-600">{{ __('Straighten your teeth with modern orthodontic solutions') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- App Download Section -->
        <section class="bg-gray-100 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-12">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div>
                            <h2 class="text-3xl font-bold mb-4">{{ __('Download Our Mobile App') }}</h2>
                            <p class="text-gray-600 mb-6">
                                {{ __('Manage your appointments, view your dental records, and stay connected with your dentist on the go.') }}
                            </p>
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="#"
                                    class="flex items-center gap-2 px-6 py-3 bg-black text-white rounded-lg hover:bg-gray-800">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.05 20.28c-.98.95-2.05.88-3.08.4-1.09-.5-2.08-.48-3.24 0-1.44.69-2.49.5-3.65-.16-2.3-1.15-4.99-3.99-6.45-6.83C.96 10.98 2.1 7.3 4.03 5.58c1.15-1.08 2.5-1.7 3.93-1.7 1.01 0 1.97.24 2.84.67.36.18.7.4 1.01.66.24-.18.5-.35.77-.5 1.08-.6 2.33-.95 3.6-.9 1.25.05 2.45.43 3.49 1.12 2.18 1.4 3.38 3.8 3.14 6.25-.24 2.45-1.8 4.74-4.22 6.1zm-1.05-15.28c-1.48 0-2.93.4-4.2 1.15-1.27.75-2.25 1.82-2.89 3.1-.64 1.28-.92 2.65-.8 4.02.12 1.37.64 2.68 1.52 3.8.88 1.12 2.05 2 3.38 2.55 1.33.55 2.75.75 4.15.6 1.4-.15 2.75-.6 3.95-1.3 1.2-.7 2.2-1.65 2.9-2.75.7-1.1 1.1-2.35 1.15-3.65.05-1.3-.25-2.55-.85-3.7-.6-1.15-1.5-2.15-2.6-2.85-1.1-.7-2.35-1.1-3.65-1.15z" />
                                    </svg>
                                    <div class="text-left">
                                        <div class="text-xs">{{ __('Download on the') }}</div>
                                        <div class="text-sm font-semibold">{{ __('App Store') }}</div>
                                    </div>
                                </a>
                                <a href="#"
                                    class="flex items-center gap-2 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.6 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.16,10.81C20.5,11.08 20.75,11.5 20.75,12C20.75,12.5 20.53,12.9 20.18,13.18L17.89,14.5L15.39,12L17.89,9.5L20.16,10.81M6.05,2.66L16.81,8.88L14.54,11.15L6.05,2.66Z" />
                                    </svg>
                                    <div class="text-left">
                                        <div class="text-xs">{{ __('Get it on') }}</div>
                                        <div class="text-sm font-semibold">{{ __('Google Play') }}</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="inline-block bg-gray-100 rounded-lg p-8">
                                <div class="text-6xl mb-4">📱</div>
                                <p class="text-gray-600">{{ __('Mobile App Coming Soon') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ __('About Us') }}</h3>
                        <p class="text-gray-400">
                            {{ __('We are committed to providing the highest quality dental care to our patients.') }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ __('Contact') }}</h3>
                        <p class="text-gray-400">{{ __('Email: info@clinic.com') }}</p>
                        <p class="text-gray-400">{{ __('Phone: +1234567890') }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ __('Follow Us') }}</h3>
                        <div class="flex gap-4">
                            <a href="#" class="text-gray-400 hover:text-white">Facebook</a>
                            <a href="#" class="text-gray-400 hover:text-white">Twitter</a>
                            <a href="#" class="text-gray-400 hover:text-white">Instagram</a>
                        </div>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}</p>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
