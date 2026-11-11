<x-layout.guest>

    <div class="mx-auto max-w-xl">
        <div class="mt-7 bg-white border border-gray-200 rounded-xl shadow-2xs dark:bg-neutral-900 dark:border-neutral-700">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Inscription</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                        Déjà inscrit ?
                        <a class="text-blue-600 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium dark:text-blue-500"
                           href="{{ route('login') }}">
                            Connectez-vous ici
                        </a>
                    </p>
                </div>
                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="mt-5">
                    @csrf
                    <div class="grid gap-y-4">

                        <!-- Nom Form Group -->
                        <div>
                            <x-label class="mb-3 dark:text-white" for="name" :value="__('Nom complet')"/>
                            <x-input id="name"
                                     class="block w-full"
                                     type="text" name="name" :value="old('name')" required autofocus />
                        </div>
                        <!-- End Nom Form Group -->

                        <!-- Email Form Group -->
                        <div>
                            <x-label class="mb-3 dark:text-white" for="email" :value="__('Adresse mail')"/>
                            <x-input id="email"
                                     class="block w-full"
                                     type="email" name="email" :value="old('email')" required />
                        </div>
                        <!-- End Email Form Group -->

                        <!-- Password Form Group -->
                        <div>
                            <x-label class="mb-3 dark:text-white" for="password" :value="__('Mot de passe')"/>
                            <x-input id="password"
                                     class="block w-full"
                                     type="password"
                                     name="password"
                                     required autocomplete="new-password" />
                        </div>
                        <!-- End Password Form Group -->

                        <!-- Confirm Password Form Group -->
                        <div>
                            <x-label class="mb-3 dark:text-white" for="password_confirmation" :value="__('Confirmer le mot de passe')"/>
                            <x-input id="password_confirmation"
                                     class="block w-full"
                                     type="password"
                                     name="password_confirmation"
                                     required />
                        </div>
                        <!-- End Confirm Password Form Group -->

                        <button type="submit"
                                class="mt-4 w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
                            {{ __('S\'inscrire') }}
                        </button>
                    </div>
                </form>
                <!-- End Form -->
            </div>
        </div>
    </div>
</x-layout.guest>
