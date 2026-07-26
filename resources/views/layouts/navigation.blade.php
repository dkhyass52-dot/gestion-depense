<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-14 items-center">

            <!-- Logo -->
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2 text-indigo-600 font-medium text-sm">
                    <div class="w-7 h-7 bg-indigo-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 stroke-white" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>
                    </div>
                    Gestion Dépenses
                </a>

                <!-- Liens -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm transition
                       {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/>
                            <path d="M4 14h6v6h-6z"/><path d="M14 14h6v6h-6z"/>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('depenses.index') }}"
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm transition
                       {{ request()->routeIs('depenses.*') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/>
                            <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/>
                            <path d="M9 12l.01 0"/><path d="M13 12l2 0"/>
                            <path d="M9 16l.01 0"/><path d="M13 16l2 0"/>
                        </svg>
                        Mes dépenses
                    </a>
                </div>
            </div>

            <!-- Partie droite -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('depenses.create') }}"
                       class="inline-flex items-center gap-1.5 bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-indigo-700 transition font-medium">
                        <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                        </svg>
                        Ajouter
                    </a>

                    <div class="w-px h-5 bg-gray-200"></div>

                    <span class="text-sm text-gray-600 font-medium">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-1.5 text-sm text-gray-400 px-2.5 py-1.5 rounded-lg hover:bg-red-50 hover:text-red-600 transition">
                            <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                                <path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/>
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                @endauth
            </div>

        </div>
    </div>
</nav>