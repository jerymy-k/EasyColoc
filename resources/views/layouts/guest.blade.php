{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ColocManager') }} - Gérez vos colocations simplement</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional Styles -->
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
    <!-- Animated background decoration -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Main Content -->
    <div class="relative min-h-screen flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <!-- Logo and Brand -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center space-x-2 group">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl shadow-lg flex items-center justify-center transform group-hover:scale-110 transition-transform duration-200">
                    <span class="text-white font-bold text-xl">CM</span>
                </div>
                <span class="text-3xl font-bold text-gray-900">{{ config('app.name', 'ColocManager') }}</span>
            </a>
            <p class="mt-3 text-gray-600 max-w-sm mx-auto">
                Simplifiez la gestion de votre colocation
            </p>
        </div>

        <!-- Card Container -->
        <div class="w-full sm:max-w-md">
            <!-- Main Card -->
            <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl border border-white/20 overflow-hidden">
                <!-- Decorative header -->
                <div class="h-2 bg-gradient-to-r from-indigo-600 to-purple-700"></div>
                
                <!-- Content -->
                <div class="px-8 py-8">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer Links -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    En utilisant ColocManager, vous acceptez nos 
                    <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">conditions d'utilisation</a> 
                    et notre 
                    <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">politique de confidentialité</a>.
                </p>
            </div>
        </div>
    </div>

    <!-- Animation Styles -->
    @push('styles')
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        
        .animate-blob {
            animation: blob 7s infinite;
        }
        
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
    @endpush

    <!-- Additional Scripts -->
    @stack('scripts')
</body>
</html>