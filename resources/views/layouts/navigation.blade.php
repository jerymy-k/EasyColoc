{{-- resources/views/layouts/navigation.blade.php --}}
<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left side -->
            <div class="flex items-center space-x-8">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">CM</span>
                    </div>
                    <span class="font-semibold text-gray-800 hidden sm:block">ColocManager</span>
                </a>

                <!-- Nav Links - Simple text only -->
                <div class="hidden sm:flex sm:space-x-4">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                        Dashboard
                    </a>
                    <a href="#" class="px-3 py-2 text-sm {{ request()->routeIs('colocations.*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                        Colocations
                    </a>
                    <a href="#" class="px-3 py-2 text-sm {{ request()->routeIs('expenses.*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                        Dépenses
                    </a>
                </div>
            </div>

            <!-- Right side - Desktop -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                <!-- Just a circle with first letter - no SVG -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                    
                    <!-- Simple logout button -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 ml-4">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                {{-- <button @click="open = !open" class="p-2 text-gray-600 hover:text-indigo-600">
                    <span class="text-xl">{{ open ? '✕' : '☰' }}</span>
                </button> --}}
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="open" class="sm:hidden border-t border-gray-200">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('dashboard') }}" class="block py-2 {{ request()->routeIs('dashboard') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                Dashboard
            </a>
            {{-- <a href="{{ route('colocations.index') }}" class="block py-2 {{ request()->routeIs('colocations.*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                Colocations
            </a>
            <a href="{{ route('expenses.index') }}" class="block py-2 {{ request()->routeIs('expenses.*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                Dépenses
            </a> --}}
            
            <div class="pt-3 mt-3 border-t border-gray-200">
                <div class="text-sm text-gray-600 mb-2">{{ Auth::user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600">
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>