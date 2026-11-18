<x-layout.app>
    <div class="mx-auto max-w-2xl py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-200 rounded-xl shadow-2xs dark:bg-neutral-900 dark:border-neutral-700">
            <div class="p-4 sm:p-7">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Ajouter une œuvre</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">
                        Renseignez les informations de l'œuvre à ajouter au catalogue.
                    </p>
                </div>

                <!-- Formulaire -->
                <form method="POST" action="{{ route('oeuvres.store') }}">
                    @csrf

                    <div class="grid gap-y-4">
                        <!-- Titres -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <x-label class="mb-2 dark:text-white" for="titre_francais" :value="__('Titre français')" />
                                <x-input id="titre_francais"
                                         class="block w-full"
                                         type="text"
                                         name="titre_francais"
                                         :value="old('titre_francais')"
                                         autofocus />
                            </div>

                            <div>
                                <x-label class="mb-2 dark:text-white" for="titre_original" :value="__('Titre original')" />
                                <x-input id="titre_original"
                                         class="block w-full"
                                         type="text"
                                         name="titre_original"
                                         :value="old('titre_original')"
                                         required />
                            </div>
                        </div>

                        <!-- Type & Statut -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <x-label class="mb-2 dark:text-white" for="type" :value="__('Type')" />
                                <select id="type"
                                        name="type"
                                        class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm block w-full dark:bg-neutral-800 dark:border-neutral-700 dark:text-white"
                                        required>
                                    <option value="" disabled {{ old('type') ? '' : 'selected' }}>Sélectionnez un type</option>
                                    <option value="anime" {{ old('type') == 'anime' ? 'selected' : '' }}>Anime</option>
                                    <option value="manga" {{ old('type') == 'manga' ? 'selected' : '' }}>Manga</option>
                                    <option value="light_novel" {{ old('type') == 'light_novel' ? 'selected' : '' }}>Light Novel</option>
                                    <option value="webtoon" {{ old('type') == 'webtoon' ? 'selected' : '' }}>Webtoon</option>
                                </select>
                            </div>

                            <div>
                                <x-label class="mb-2 dark:text-white" for="statut" :value="__('Statut')" />
                                <select id="statut"
                                        name="statut"
                                        class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm block w-full dark:bg-neutral-800 dark:border-neutral-700 dark:text-white"
                                        required>
                                    <option value="" disabled {{ old('statut') ? '' : 'selected' }}>Sélectionnez un statut</option>
                                    <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                    <option value="termine" {{ old('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                                    <option value="a_venir" {{ old('statut') == 'a_venir' ? 'selected' : '' }}>À venir</option>
                                    <option value="en_pause" {{ old('statut') == 'en_pause' ? 'selected' : '' }}>En pause</option>
                                </select>
                            </div>
                        </div>

                        <!-- Genre & Année de parution -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <x-label class="mb-2 dark:text-white" for="genre" :value="__('Genre')" />
                                <x-input id="genre"
                                         class="block w-full"
                                         type="text"
                                         name="genre"
                                         placeholder="Action, Aventure, Fantasy..."
                                         :value="old('genre')" />
                            </div>

                            <div>
                                <x-label class="mb-2 dark:text-white" for="annee_parution" :value="__('Année de parution')" />
                                <x-input id="annee_parution"
                                         class="block w-full"
                                         type="number"
                                         name="annee_parution"
                                         min="1900"
                                         max="{{ date('Y') + 5 }}"
                                         :value="old('annee_parution')" />
                            </div>
                        </div>

                        <!-- Auteur & Studio d'animation -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <x-label class="mb-2 dark:text-white" for="auteur" :value="__('Auteur')" />
                                <x-input id="auteur"
                                         class="block w-full"
                                         type="text"
                                         name="auteur"
                                         :value="old('auteur')" />
                            </div>

                            <div>
                                <x-label class="mb-2 dark:text-white" for="studio_animation" :value="__('Studio d\'animation')" />
                                <x-input id="studio_animation"
                                         class="block w-full"
                                         type="text"
                                         name="studio_animation"
                                         :value="old('studio_animation')" />
                            </div>
                        </div>

                        <!-- Nombre de tomes & Nombre d'épisodes -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <x-label class="mb-2 dark:text-white" for="nombre_tomes" :value="__('Nombre de tomes')" />
                                <x-input id="nombre_tomes"
                                         class="block w-full"
                                         type="number"
                                         name="nombre_tomes"
                                         min="1"
                                         :value="old('nombre_tomes')" />
                            </div>

                            <div>
                                <x-label class="mb-2 dark:text-white" for="nombre_episodes" :value="__('Nombre d\'épisodes')" />
                                <x-input id="nombre_episodes"
                                         class="block w-full"
                                         type="number"
                                         name="nombre_episodes"
                                         min="1"
                                         :value="old('nombre_episodes')" />
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="mt-4 flex items-center justify-end gap-x-3">
                            <a href="{{ route('oeuvres.index') }}"
                               class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700">
                                Annuler
                            </a>
                            <button type="submit"
                                    class="py-2.5 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700">
                                {{ __('Ajouter l\'œuvre') }}
                            </button>
                        </div>
                    </div>
                </form>
                <!-- Fin Formulaire -->
            </div>
        </div>
    </div>
</x-layout.app>
