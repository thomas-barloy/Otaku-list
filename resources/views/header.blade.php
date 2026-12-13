<header>
    <nav>
        <div class="nav-group">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Otaku List</a>
            <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])><i class="fa-solid fa-envelope"></i> Contact</a>
            <a href="{{ route('presentation') }}" @class(['is-active' => request()->routeIs('presentation')])><i class="fa-solid fa-users-rectangle"></i> Présentation</a>
            <a href="{{ route('oeuvres.index') }}" @class(['is-active' => request()->routeIs('oeuvres.*')])><i class="fa-solid fa-palette"></i> Œuvres</a>
        </div>

        <div class="nav-group">
            @guest
                <a href="{{ route('register') }}" @class(['is-active' => request()->routeIs('register')])><i class="fa-solid fa-id-card"></i> Enregistrement</a>
                <a href="{{ route('login') }}" @class(['is-active' => request()->routeIs('login')])><i class="fa-solid fa-right-to-bracket"></i> Connexion</a>
            @endguest

            @auth
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="nav-btn flex items-center gap-2 focus:outline-none">
                        <i class="fa-solid fa-user"></i>
                        <span>{{ Auth::user()->name }}</span>
                        <i class="fa-solid fa-caret-down"></i>
                    </button>
                    <div x-cloak x-show="open" @click.outside="open = false"
                         x-transition.origin.top.right
                         class="nav-dropdown absolute right-0 mt-2 w-52 z-10">
                        <a href="{{ route('profil.show') }}" class="flex w-full items-center justify-start gap-2 px-3 py-2">
                            <i class="fa-solid fa-address-card"></i> Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-btn flex w-full items-center justify-start gap-2 px-3 py-2">
                                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>
</header>
