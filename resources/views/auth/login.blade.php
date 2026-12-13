<x-layout.guest>

    <div class="mx-auto max-w-xl">
        <div class="auth-card mt-7">
            <div>
                <div class="text-center">
                    <h1>Connexion</h1>
                    <p class="auth-text">
                        Pas encore inscrit ?
                        <a class="auth-link"
                           href="{{route('register')}}">
                            Inscrivez-vous ici
                        </a>
                    </p>
                </div>
                <!-- Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="grid gap-y-4">
                        <!-- Form Group -->
                        <div>
                            <x-label class="mb-2" for="email" :value="__('Adresse mail')"/>
                            <x-input id="email"
                                     class="block w-full"
                                     type="email" name="email" :value="old('email')" required/>
                        </div>
                        <!-- End Form Group -->
                        <!-- Form Group -->
                        <div>
                            <div class="flex flex-wrap justify-between items-center gap-2 mb-2">
                                <x-label for="password" :value="__('Mot de passe')"/>
                                <a class="auth-link text-sm"
                                   href="{{route('password.request')}}">Mot de passe oublié ?</a>
                            </div>

                            <x-input id="password"
                                     class="block w-full"
                                     type="password"
                                     name="password"
                                     required/>

                        </div>
                        <!-- End Form Group -->

                        <!-- Checkbox -->
                        <div class="flex items-center">
                            <div class="flex">
                                <x-input id="remember-me"
                                         class="shrink-0 mt-0.5"
                                         name="remember-me" type="checkbox"/>
                            </div>
                            <div class="ms-3">
                                <x-label for="remember-me">Rester connecté</x-label>
                            </div>
                        </div>
                        <!-- End Checkbox -->

                        <button type="submit"
                                class="w-full py-3">
                            {{ __('Se connecter') }}
                        </button>
                    </div>
                </form>
                <!-- End Form -->
            </div>
        </div>
    </div>
</x-layout.guest>
