{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>

    @push('styles')
        <style>
            .stat-card {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .stat-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            }
        </style>
    @endpush

    <x-slot name="header">
        Tableau de bord
    </x-slot>

                </div>
            </div>

    <x-slot name="headerActions">
        <!-- Quick action buttons -->
        <a href="#"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linecap="round" d="M12 4v16m8-8H4" />
            </svg>
            Nouvelle colocation
        </a>
    </x-slot>
                </div>
            </div>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="mb-8 bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-8 sm:px-8 sm:py-10">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-white mb-2">
                                Content de vous revoir, {{ Auth::user()->name }} ! 👋
                            </h1>
                            <p class="text-indigo-100 text-lg">
                                Gérez vos colocations et suivez vos dépenses en toute simplicité.
                            </p>
                        </div>
                        <div class="hidden sm:block">
                            <svg class="w-24 h-24 text-white opacity-20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                                <path d="M17 21v-4H7v4" />
                                <path d="M12 7v6" />
                                <path d="M9 10h6" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Colocations actives -->
                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-indigo-100 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round"
                                    d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+2 cette
                            semaine</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1">3</h3>
                    <p class="text-sm text-gray-600">Colocations actives</p>
                </div>

                <!-- Membres total -->
                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1">12</h3>
                    <p class="text-sm text-gray-600">Membres au total</p>
                </div>

                <!-- Dépenses du mois -->
                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+15%</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1">1 250 €</h3>
                    <p class="text-sm text-gray-600">Dépenses du mois</p>
                </div>

                <!-- Réputation -->
                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1">4.8/5</h3>
                    <p class="text-sm text-gray-600">Réputation moyenne</p>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Colocations -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Mes colocations -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="font-semibold text-gray-900">Mon colocations</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div class="px-6 py-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                            <span class="text-indigo-600 font-semibold">A</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Appartement Centre</h4>
                                            <p class="text-sm text-gray-500">4 membres · 2 dépenses ce mois</p>
                                        </div>
                                    </div>
                                    <a href="#" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Voir
                                        →</a>
                                </div>
                            </div>
                            <div class="px-6 py-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <span class="text-purple-600 font-semibold">M</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Maison de campagne</h4>
                                            <p class="text-sm text-gray-500">3 membres · 5 dépenses ce mois</p>
                                        </div>
                                    </div>
                                    <a href="#" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Voir
                                        →</a>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <a href="#"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-800 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linecap="round" d="M12 4v16m8-8H4" />
                                </svg>
                                Créer une nouvelle colocation
                            </a>
                        </div>
                    </div>

                    <!-- Dépenses récentes -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="font-semibold text-gray-900">Dépenses récentes</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div class="px-6 py-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linecap="round"
                                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Courses alimentaires</h4>
                                            <p class="text-sm text-gray-500">Appartement Centre · 45.50 €</p>
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-500">Hier</span>
                                </div>
                            </div>
                            <div class="px-6 py-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linecap="round"
                                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Électricité</h4>
                                            <p class="text-sm text-gray-500">Maison de campagne · 89.90 €</p>
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-500">Il y a 3 jours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Solde et remboursements -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="font-semibold text-gray-900">Mon solde</h3>
                        </div>
                        <div class="p-6">
                            <div class="text-center mb-4">
                                <span class="text-3xl font-bold text-green-600">+125.50 €</span>
                                <p class="text-sm text-gray-500 mt-1">Solde actuel</p>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Dépensé ce mois</span>
                                    <span class="font-medium text-gray-900">320.50 €</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">À recevoir</span>
                                    <span class="font-medium text-green-600">195.00 €</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">À payer</span>
                                    <span class="font-medium text-red-600">70.50 €</span>
                                </div>
                            </div>
                            <button
                                class="mt-4 w-full bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-medium py-2 px-4 rounded-lg transition-colors text-sm">
                                Voir les détails
                            </button>
                        </div>
                    </div>

                    <!-- Activité récente -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="font-semibold text-gray-900">Activité récente</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div class="px-6 py-3">
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium text-gray-900">Marie</span> a payé une dépense
                                </p>
                                <p class="text-xs text-gray-400 mt-1">Il y a 2 heures</p>
                            </div>
                            <div class="px-6 py-3">
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium text-gray-900">Pierre</span> a rejoint "Appartement Centre"
                                </p>
                                <p class="text-xs text-gray-400 mt-1">Il y a 1 jour</p>
                            </div>
                            <div class="px-6 py-3">
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium text-gray-900">Sophie</span> a marqué un paiement comme
                                    effectué
                                </p>
                                <p class="text-xs text-gray-400 mt-1">Il y a 2 jours</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Any dashboard-specific JavaScript can go here
            console.log('Dashboard loaded');
        </script>
    @endpush
</x-app-layout>