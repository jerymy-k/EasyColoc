{{-- resources/views/colocations/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('colocations.index') }}"
                    class="text-black-600 hover:text-black-900 dark:text-black-400 dark:hover:text-black-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linecap="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-black-200 leading-tight">
                    {{ $colocation->name }}
                </h2>
            </div>
            @if(session('success'))
                <div
                    class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="font-semibold">Erreur(s) :</span>
                    </div>
                    <ul class="list-disc list-inside ml-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @can('update', $colocation)
                <div class="flex items-center gap-2">
                    <button onclick="document.getElementById('categoryModal').classList.remove('hidden')"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out flex items-center gap-2">
                        <span class="material-symbols-outlined">category</span>
                        Ajouter une categorie
                    </button>
                    <button onclick="document.getElementById('inviteMemberModal').classList.remove('hidden')"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linecap="round"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Inviter
                    </button>
                </div>
                <div id="inviteMemberModal" tabindex="-1"
                    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center">
                    <div class="relative w-full max-w-md max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Inviter un membre
                                </h3>
                                <button onclick="document.getElementById('inviteMemberModal').classList.add('hidden')"
                                    type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Modal body -->
                            <form method="POST" action="{{ route('colocations.invite', $colocation->id) }}" class="p-6">
                                @csrf

                                <div class="space-y-4">
                                    <div>
                                        <label for="email"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Email du membre à inviter
                                        </label>
                                        <input type="email" name="email" id="email"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                            placeholder="email@exemple.com" required>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end mt-6 space-x-3">
                                    <button type="button"
                                        onclick="document.getElementById('inviteMemberModal').classList.add('hidden')"
                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                        Annuler
                                    </button>
                                    <button type="submit"
                                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                                        Envoyer l'invitation
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div id="categoryModal" tabindex="-1"
                    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center">
                    <div class="relative w-full max-w-md max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Ajouter une catégorie
                                </h3>
                                <button onclick="document.getElementById('categoryModal').classList.add('hidden')"
                                    type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Modal body -->
                            <form method="POST" action="{{ route('colocations.category', $colocation->id) }}" class="p-6">
                                @csrf

                                <div class="space-y-4">
                                    <div>
                                        <label for="name"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Nom de la catégorie
                                        </label>
                                        <input type="text" name="name" id="name"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                            placeholder="Nom de la catégorie" required>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end mt-6 space-x-3">
                                    <button type="button"
                                        onclick="document.getElementById('categoryModal').classList.add('hidden')"
                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                        Annuler
                                    </button>
                                    <button type="submit"
                                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                                        Créer la catégorie
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="">
        <div class="">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne principale (gauche) - Dépenses -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Dépenses récentes -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Dépenses récentes
                            </h3>

                            <!-- Filtre par mois -->
                            {{-- <div class="mb-4 flex items-center gap-2">
                                <label class="text-sm text-gray-600 dark:text-gray-400">Filtrer par mois:</label>
                                <select
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <option selected>Tous les mois</option>
                                    <option>Janvier 2024</option>
                                    <option>Février 2024</option>
                                    <option>Mars 2024</option>
                                </select>
                            </div> --}}

                            <!-- Tableau des dépenses -->
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                    <thead
                                        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">TITRE</th>
                                            <th scope="col" class="px-6 py-3">CATÉGORIE</th>
                                            <th scope="col" class="px-6 py-3">PAYEUR</th>
                                            <th scope="col" class="px-6 py-3">MONTANT</th>
                                            <th scope="col" class="px-6 py-3">DATE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($colocation->expenses as $expense)
                                        <tr
                                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                            <td class="px-6 py-4">
                                                <div class="font-medium text-gray-900 dark:text-white">{{
                                                    $expense->title }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $expense->category->name }}</div> 
                                            </td>
                                            
                                            <td class="px-6 py-4">{{ $expense->payer->name }}</td>
                                            <td class="px-6 py-4 font-medium">{{ number_format($expense->montant, 2) }} €
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                                {{ $expense->created_at->format('d/m/Y') }}</td>
                                            
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4"
                                                class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                                Aucune dépense pour le moment.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <button onclick="openExpenseModal()"
                                    class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linecap="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Ajouter une dépense
                                </button>
                            </div>
                            {{-- Modal d'ajout de dépense --}}
                            <div id="addExpenseModal" tabindex="-1"
                                class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center">
                                <div class="relative w-full max-w-md max-h-full">
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                        <!-- Modal header -->
                                        <div
                                            class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                                Ajouter une dépense
                                            </h3>
                                            <button onclick="closeExpenseModal()" type="button"
                                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linecap="round"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Modal body -->
                                        <form method="POST"
                                            action="{{ route('colocations.expense.store', $colocation) }}" class="p-6">
                                            @csrf

                                            <div class="space-y-4">
                                                    <label
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Titre
                                                    </label>
                                                    <input type="text" name="title"
                                                        class="w-full p-2.5 border rounded-lg" required>

                                                    <label
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Montant (€)
                                                    </label>
                                                    <input type="number" name="amount" step="0.01"
                                                        class="w-full p-2.5 border rounded-lg" required>
                                                    <label
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Catégorie
                                                    </label>
                                                    <select name="category_id" class="w-full p-2.5 border rounded-lg"
                                                        required>
                                                        <option value="">Sélectionnez une catégorie</option>
                                                        @foreach ($category as $cate)
                                                            <option value="{{$cate->id}}">{{$cate->name}}</option>
                                                        @endforeach
                                                    </select>
                                            </div>

                                            <!-- Modal footer -->
                                            <div class="flex items-center justify-end mt-6 space-x-3">
                                                <button type="button" onclick="closeExpenseModal()"
                                                    class="px-4 py-2 bg-gray-200 rounded-lg">
                                                    Annuler
                                                </button>
                                                <button type="submit"
                                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                                                    Ajouter
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function openExpenseModal() {
                                    document.getElementById('addExpenseModal').classList.remove('hidden');
                                }

                                function closeExpenseModal() {
                                    document.getElementById('addExpenseModal').classList.add('hidden');
                                }

                                document.addEventListener('keydown', function (e) {
                                    if (e.key === 'Escape') {
                                        closeExpenseModal();
                                    }
                                });
                            </script>
                        </div>
                    </div>

                    <!-- Qui doit à qui ? -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Qui doit à qui ?
                            </h3>

                            <div class="space-y-2">
                                @foreach ($quiDoitAQui as $item)
                                    <div
                                        class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-gray-900 dark:text-white">{{ $item->doitPaye->name }}</span>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linecap="round"
                                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                            <span class="font-medium text-gray-900 dark:text-white">{{ $item->aUser->name }}</span>
                                        </div>
                                        <span class="text-indigo-600 dark:text-indigo-400 font-medium">{{ number_format($item->montant, 2) }} €</span>
                                        @if ($item->doitPaye->id === auth()->id())
                                            <form method="POST" action="{{ route('colocations.payer', [$colocation->id, $item->doit_paye_id, $item->a_user_id]) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 font-medium flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linecap="round"
                                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Payer
                                                </button>
                                            </form>
                                        
                                        @endif
                                    </div>
                                @endforeach
                                        
                            </div>

                            <!-- Message si aucune dette -->
                            {{--
                            <p class="text-gray-500 dark:text-gray-400 text-center py-4">
                                Tout est équilibré ! 🎉
                            </p>
                            --}}
                        </div>
                    </div>
                </div>

                <!-- Colonne latérale (droite) - Membres et actions -->
                <div class="space-y-6">
                    <!-- Membres de la coloc -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Membres de la coloc
                            </h3>

                            <div class="space-y-3">
                                @foreach($colocation->activeMembers as $member)
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-8 h-8 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center">
                                                <span class="text-indigo-600 dark:text-indigo-300 font-medium text-sm">
                                                    {{ substr($member->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <span class="text-gray-900 dark:text-white">{{ $member->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="text-white">
                                                {{ $member->reputation }} 
                                            </div>
                                            @if($member->pivot->role === 'owner')
                                            <span class="material-symbols-outlined text-yellow-600">crown</span>
                                        @else
                                            @can('update', $colocation)
                                                <a href="{{ route('colocations.remove-member', ['colocation' => $colocation, 'member' => $member]) }}"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?')">
                                                    <span class="material-symbols-outlined text-red-600">delete</span>
                                                </a>
                                            @endcan
                                        @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 space-y-3">
                            @can('delete', $colocation)
                                <form method="POST" action="{{ route('colocations.cancel', $colocation->id) }}"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette colocation ?')">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-medium flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Annuler la colocation
                                    </button>
                                </form>
                            @endcan

                            <a href="{{ route('colocations.index') }}"
                                class="block text-left text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 font-medium flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linecap="round"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Retour
                            </a>
                            @if ($colocation->owner_id !== auth()->id())
                            <form method="POST" action="{{ route('colocations.leave', $colocation->id) }}"
                                onsubmit="return confirm('Êtes-vous sûr de vouloir quitter cette colocation ?')">
                                @csrf
                                @method('POST')
                                <button type="submit"
                                    class="w-full text-left text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 font-medium flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linecap="round"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Quitter la colocation
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  


    @push('scripts')
        <script>
            // Fermer le modal avec Echap
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    document.getElementById('inviteMemberModal')?.classList.add('hidden');
                }
            });

            // Fermer en cliquant dehors
            document.getElementById('inviteMemberModal')?.addEventListener('click', function (e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });
        </script>
    @endpush
</x-app-layout>