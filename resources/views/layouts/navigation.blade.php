<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- KIRI -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('jemaat.dashboard') }}"
                       class="text-lg font-bold">
                        HKBP Mahanaim
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-900">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('jemaat.dashboard') }}"
                           class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-900">
                            Dashboard Jemaat
                        </a>
                    @endif
                </div>
            </div>

            <!-- KANAN -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="relative">
                    <button onclick="document.getElementById('user-menu').classList.toggle('hidden')"
                        class="flex items-center text-sm font-medium text-gray-700">
                        {{ Auth::user()->name }}
                        <span class="ml-2 text-xs text-gray-500">
                            ({{ auth()->user()->role === 'admin' ? 'Admin BPH' : 'Jemaat' }})
                        </span>
                        <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                        </svg>
                    </button>

                    <div id="user-menu" class="hidden absolute right-0 mt-2 w-40 bg-white border rounded shadow-md">
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm hover:bg-gray-100">Profil</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>
