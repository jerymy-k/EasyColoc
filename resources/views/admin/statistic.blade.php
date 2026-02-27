{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ADMIN
            </h2>
            <span class="text-sm text-gray-500">Supervision globale</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Users Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">UTILISATEURS</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-3xl font-bold text-gray-800">{{ $users_count }}</span>
                        <span class="text-sm text-gray-500">Total</span>
                    </div>
                </div>

                <!-- Colocations Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">COLOCATIONS</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-3xl font-bold text-gray-800">{{ $colocations_count }}</span>
                        <span class="text-sm text-gray-500">Actives</span>
                    </div>
                </div>

                <!-- Expenses Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">DÉPENSES</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-3xl font-bold text-gray-800">0</span>
                        <span class="text-sm text-gray-500">Total cumulé</span>
                    </div>
                </div>

                <!-- Banned Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">BANNIS</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-3xl font-bold text-gray-800">0</span>
                        <span class="text-sm text-gray-500">À surveiller</span>
                    </div>
                </div>
            </div>

            <!-- Users Management Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-700">Gestion des Utilisateurs</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UTILISATEUR</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">EMAIL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RÉPUTATION</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUT</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Admin User Row -->
                            @foreach ($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $user->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-gray-600 font-semibold text-sm">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $user->reputation }} pts</td>
                                <td class="px-6 py-4">
                                    @if ($user->status === 'active')
                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">{{ $user->status }}</span>
                                    @else
                                    <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">{{ $user->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.ban-user', $user->id) }}" class="text-xs font-medium text-red-600 hover:text-red-900 border border-red-200 hover:border-red-300 px-3 py-1 rounded">
                                        Toggle Ban
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>