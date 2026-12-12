<header class="sticky top-0 bg-white border-b h-16 flex items-center justify-between px-6">

    <div class="flex items-center gap-3">

        <button
            @click="sidebarOpen=!sidebarOpen"
            class="lg:hidden text-gray-600 focus:outline-none"
        >
            ☰
        </button>

        <h1 class="font-semibold text-lg text-gray-800">
            @yield('page-title','Dashboard')
        </h1>

    </div>

    <div class="hidden md:flex items-center">
        <form action="{{ route('global.search') }}" method="GET" class="flex items-center">
            <input 
                type="text" 
                name="q" 
                value="{{ request('q') }}" 
                placeholder="Cari NIK / Nama / No. KK..." 
                class="px-3 py-1.5 text-sm border rounded-l-md focus:ring-indigo-500 focus:border-indigo-500 border-gray-300 w-64"
            >
            <button 
                type="submit" 
                class="px-3 py-1.5 bg-indigo-600 text-white text-sm rounded-r-md hover:bg-indigo-700 transition"
            >
                Cari
            </button>
        </form>
    </div>

    <div class="flex items-center gap-3">

        <div class="text-right hidden sm:block">
            <div class="font-semibold text-sm text-gray-800">
                {{ auth()->user()->name }}
            </div>

            <div class="text-xs text-gray-500 uppercase">
                {{ auth()->user()->role }}
            </div>
        </div>

        <div x-data="{open:false}" class="relative">

            <button
                @click="open=!open"
                class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center font-semibold text-sm shadow-sm"
            >
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </button>

            <div
                x-show="open"
                @click.outside="open=false"
                class="absolute right-0 mt-2 w-44 rounded-md bg-white shadow-lg border py-1 z-50"
            >

                <a
                    href="{{ route('profile.edit') }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                >
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</header>