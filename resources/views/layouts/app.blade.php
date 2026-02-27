{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EasyColoc') }}</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="flex">
        <!-- Include Sidebar -->
        @include('components.sidebare')

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            @isset($header)
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">{{ $header }}</h1>
                </div>
            @endisset

            {{ $slot }}
        </main>
    </div>
</body>

</html>