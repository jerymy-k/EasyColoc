{{-- resources/views/layouts/sidebar.blade.php --}}
<aside class="fixed left-0 top-0 h-full w-64 bg-white border-r border-gray-200 flex flex-col">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-100">
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold">EC</span>
            </div>
            <span class="font-semibold text-gray-800">EasyColoc</span>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="flex-1 p-4">
        <div class="space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linecap="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Colocations -->
            <a href="{{ route('colocations.index') }}"
                class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 {{ request()->routeIs('colocation') ? 'bg-indigo-50 text-indigo-600' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linecap="round" stroke-width="2"
                        d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                </svg>
                <span>Colocations</span>
            </a>
        </div>

        <!-- Admin Section -->
        <div class="mt-8">
            @if (auth()->user()->role === 'admin')

                <div class="mt-2 space-y-1">
                    <a href="{{ route('admin.statistic') }}"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 {{ request()->routeIs('admin.statistic') ? 'bg-indigo-50 text-indigo-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linecap="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Admin</span>
                    </a>
                </div>
            @endif

            <div class="mt-2 space-y-1">
                <!-- Profile -->
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 {{ request()->routeIs('profile.*') ? 'bg-indigo-50 text-indigo-600' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linecap="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Profile</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Reputation Section (bottom) -->
    <div class="p-4 border-t border-gray-100">
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">VOTRE RÉPUTATION</h4>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-gray-800">{{ auth()->user()->reputation }}</span>
                <span class="text-sm text-gray-500">points</span>
            </div>
            <!-- Optional progress bar -->
            <div class="mt-2 h-1 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full w-0 bg-indigo-600 rounded-full"></div>
            </div>
        </div>
    </div>

    <!-- User Info (optional at bottom) -->
    <div class="p-4 border-t border-gray-100">
        <div class="flex items-center space-x-3">
            <div
                class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-red-600 hover:text-red-800">
                    Quitter
                </button>
            </form>
        </div>
    </div>
</aside>