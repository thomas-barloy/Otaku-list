<x-layout.app>
    <div class="mx-auto max-w-2xl py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-200 rounded-xl shadow-2xs dark:bg-neutral-900 dark:border-neutral-700">
            <div class="p-4 sm:p-7">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Ajouter une œuvre</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">
                        Remplissez les informations ci-dessous pour ajouter une nouvelle œuvre à la liste.
                    </p>
                </div>

                <!-- Formulaire -->
                <form method="POST" action="{{ route('oeuvres.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid gap-y-4">
                        <!-- Titre -->
                        <div>
                            <x-label class="mb-2 dark:text-white" for="titre" :value="__('Titre de l\'œuvre')" />
                            <x-input id="titre"
                                     class="block w-full"
                                     type="text"
                                     name="titre"
                                     :value="old('titre')"
                                     required
                                     autofocus />
                        </div>

                        <!-- Type (Anime, Manga, etc.) -->
                        <div>
                            <x-label class="mb-2 dark:text-white" for="type" :value="__('Type')" />
                            <select id="type"
                                    name="type"
                                    class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm block w-full dark:bg-neutral-800 dark:border-neutral-700 dark:text-white"
                                    required>
                                <option value="" disabled {{ old('type') ? '' : 'selected' }}>Sélectionnez un type</option>
                                <option value="Anime" {{ old('type') == 'Anime' ? 'selected' : '' }}>Anime</option>
                                <option value="Manga" {{ old('type') == 'Manga' ? 'selected' : '' }}>Manga</option>
                                <option value="Light Novel" {{ old('type') == 'Light Novel' ? 'selected' : '' }}>Light Novel</option>
                                <option value="Webtoon" {{ old('type') == 'Webtoon' ? 'selected' : '' }}>Webtoon</option>
                            </select>
                        </div>

                        <!-- Auteur / Studio -->
                        <div>
                            <x-label class="mb-2 dark:text-white" for="auteur" :value="__('Auteur / Studio')" />
                            <x-input id="auteur"
                                     class="block w-full"
                                     type="text"
                                     name="auteur"
                                     :value="old('auteur')"
                                     required />
                        </div>

                        <!-- Nombre d'épisodes ou de tomes -->
                        <div>
                            <x-label class="mb-2 dark:text-white" for="nb_episodes" :value="__('Nombre d\'épisodes / tomes')" />
                            <x-input id="nb_episodes"
                                     class="block w-full"
                                     type="number"
                                     name="nb_episodes"
                                     min="1"
                                     :value="old('nb_episodes')" />
                        </div>

                        <!-- Synopsis / Description -->
                        <div>
                            <x-label class="mb-2 dark:text-white" for="synopsis" :value="__('Synopsis')" />
                            <textarea id="synopsis"
                                      name="synopsis"
                                      rows="4"
                                      class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm block w-full dark:bg-neutral-800 dark:border-neutral-700 dark:text-white"
                                      required>{{ old('synopsis') }}</textarea>
                        </div>

                        <!-- Image de couverture (Optionnel) -->
                        <div>
                            <x-label class="mb-2 dark:text-white" for="image" :value="__('Image de couverture (URL ou fichier)')" />
                            <x-input id="image"
                                     class="block w-full"
                                     type="text"
                                     name="image"
                                     placeholder="https://..."
                                     :value="old('image')" />
                        </div>

                        <!-- Boutons d'action -->
                        <div class="mt-4 flex items-center justify-end gap-x-3">
                            <a href="{{ route('oeuvres.index') }}"
                               class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700">
                                Annuler
                            </a>
                            <button type="submit"
                                    class="py-2.5 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700">
                                {{ __('Enregistrer l\'œuvre') }}
                            </button>
                        </div>
                    </div>
                </form>
                <!-- Fin Formulaire -->
            </div>
        </div>
    </div>
</x-layout.app>
