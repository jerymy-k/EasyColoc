{{-- resources/views/colocations/index.blade.php --}}
<x-app-layout>

    <x-slot name="header">
        <div class="flex gap-4 items-center">
            <h2 class="font-semibold text-xl text-black-800">
                Mes Colocations
            </h2>
            <button onclick="document.getElementById('newColocationModal').classList.remove('hidden')"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linecap="round" d="M12 4v16m8-8H4" />
                </svg>
                Nouvelle colocation
            </button>
        </div>
    </x-slot>
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Succès ! </strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>

    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Erreur ! </strong>
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>

    @endif
    <div class="">

        <div class="flex gap-6 flex-wrap mt-6">
            @if ($colocations->count() > 0)
                @foreach($colocations as $coloc)
                    <div
                        class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 hover:shadow-lg transition-shadow w-[400px] h-[200px] flex flex-col justify-between">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                {{ $coloc->name }}
                            </h4>
                            @if (auth()->user()->id === $coloc->owner_id)
                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-yellow-600">crown</span>
                                    <span class="text-xs text-yellow-600 font-semibold">OWNER</span>
                                </div>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                            {{ $coloc->description ?? 'Aucune description' }}
                        </p>
                        <div class="flex justify-between items-center">
                            @if ($coloc->status === 'cancelled')
                                <span class="text-sm text-gray-500 italic">Cette colocation a été annulée</span>

                            @elseif ($coloc->pivot->left_at === null)
                                <a href="{{ route('colocations.show', $coloc->id) }}"
                                    class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm font-medium">
                                    Voir détails →
                                </a>
                            
                            @else
                                <span class="text-sm text-gray-500 italic">Vous avez quitté cette colocation</span>
                            @endif
                            
                        </div>
                    </div>

                @endforeach
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linecap="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Aucune colocation</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Commencez par en créer une nouvelle.
                    </p>
                    <div class="mt-6">
                        <button onclick="document.getElementById('newColocationModal').classList.remove('hidden')"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Créer une colocation
                        </button>
                    </div>
                </div>
            @endif

        </div>
    </div>
    <!-- Modal Nouvelle Colocation -->
    <div id="newColocationModal" tabindex="-1"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full h-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 bg-opacity-50 backdrop-blur-sm flex items-center justify-center ">
        <div class="relative w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        NOUVELLE COLOCATION
                    </h3>
                    <button onclick="document.getElementById('newColocationModal').classList.add('hidden')"
                        type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="sr-only">Fermer</span>
                    </button>
                </div>

                <!-- Modal body -->
                <form method="POST" action="{{ route('colocations.store') }}" class="p-6">
                    @csrf

                    <div class="space-y-4">
                        <!-- Nom de la colocation -->
                        <div>
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Nom de la colocation
                            </label>
                            <input type="text" name="name" id="name"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                placeholder="Ex : Résidence Les Lilas" required>
                        </div>

                        <!-- Description optionnelle -->
                        <div>
                            <label for="description"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Description (optionnel)
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                placeholder="Décrivez brièvement votre colocation..."></textarea>
                        </div>
                    </div>

                    <!-- Modal footer -->
                    <div class="flex items-center justify-end mt-6 space-x-3">
                        <button type="button"
                            onclick="document.getElementById('newColocationModal').classList.add('hidden')"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-500 rounded-lg hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 transition-colors dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
                            Créer la colocation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Fermer le modal avec la touche Echap
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    document.getElementById('newColocationModal').classList.add('hidden');
                }
            });

            // Fermer le modal en cliquant en dehors
            document.getElementById('newColocationModal').addEventListener('click', function (e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });
        </script>
    @endpush
</x-app-layout>