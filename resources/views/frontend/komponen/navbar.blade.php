<!-- Desktop Header -->
<header class="fixed top-0 z-50 w-full justify-between rounded-b-lg shadow bg-green-400 py-2 px-6 hidden sm:flex">
    {{-- LOGO --}}
    <div class="w-auto">
        <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
            type="button"
            class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
            <span class="sr-only">Open sidebar</span>
            <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path clip-rule="evenodd" fill-rule="evenodd"
                    d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                </path>
            </svg>
        </button>
        <a href="https://flowbite.com" class="flex ml-2 mt-1 md:mr-24">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-8 mr-3" alt="FlowBite Logo" />
            <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap text-white">Logo Korsa</span>
        </a>
    </div>
    {{-- END LOGO --}}

    {{-- AKUN & MENU --}}
    <div x-data="{ isOpen: false }" class="relative w-auto mr-5 flex justify-end">
        <div class="items-center hidden w-full mr-10 md:flex md:w-auto" id="navbar-sticky">
            <ul
                class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-green-100 rounded-lg bg-green-300 md:flex-row md:space-x-8 md:mt-0 md:border-0 md:bg-green-400">
                <li>
                    <a href="{{ route('home') }}"
                        class=" 
                        {{ $title === 'Home' ? 'text-gray-100' : '' }} 
                        block py-2 pl-3 pr-4 rounded hover:opacity-75 md:hover:bg-transparent md:border-0 md:p-0">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('homeArtikel') }}"
                        class=" 
                        {{ $title === 'Artikel' ? 'text-gray-100' : '' }} 
                        block py-2 pl-3 pr-4 rounded hover:opacity-75 md:hover:bg-transparent md:border-0 md:hover:text-gray-500 md:p-0">
                        Artikel
                    </a>
                </li>
            </ul>
        </div>
        @auth
            <button @click="isOpen = !isOpen"
                class="realtive z-10 w-12 h-12 rounded-full overflow-hidden border-4 border-gray-400 hover:border-gray-300 focus:border-gray-300 focus:outline-none">
                <img src="https://source.unsplash.com/uJ8LNVCBjFQ/400x400">
            </button>
            <button x-show="isOpen" @click="isOpen = false" class="h-full w-full fixed inset-0 cursor-default"></button>
            <div x-show="isOpen" class="absolute w-32 bg-white rounded-lg shadow-lg py-2 mt-16">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 account-link hover:text-white">Dashboard</a>
                <a href="{{ route('logout') }}" class="block px-4 py-2 account-link hover:text-white">Log Out</a>
            </div>
        @else
            <a href="{{ route('login.index') }}">
                <button type="button"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center mr-3 md:mr-0">Log
                    In</button>
            </a>
        @endauth
    </div>
    {{-- END AKUN --}}
</header>

<!-- Mobile Header & Nav -->
<header x-data="{ isOpen: false }" class="fixed top-0 z-50 w-full bg-green-400 py-5 px-6 sm:hidden">
    <div class="flex items-center justify-between">
        <a href="index.html" class="text-white text-3xl font-semibold uppercase hover:text-gray-300">KORSA</a>
        <button @click="isOpen = !isOpen" class="text-white text-3xl focus:outline-none">
            <i x-show="!isOpen" class="fas fa-bars"></i>
            <i x-show="isOpen" class="fas fa-times"></i>
        </button>
    </div>

    <!-- Dropdown Nav -->
    <nav :class="isOpen ? 'flex' : 'hidden'" class="flex flex-col pt-4">
        <a href="{{ route('home') }}"
            class="{{ $title === 'Home' ? 'text-gray-900' : '' }} flex items-center hover:opacity-75 text-white py-4 pl-6 nav-item">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Home
        </a>
        <a href="{{ route('homeArtikel') }}"
            class=" {{ $title === 'Artikel' ? 'text-gray-900' : '' }}flex items-center hover:opacity-75 text-white py-4 pl-6 nav-item">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Artikel
        </a>
        <a href="{{ route('dashboard') }}" class="flex items-center text-white hover:opacity-75 py-2 pl-4 nav-item">
            <i class="fas fa-cogs mr-3"></i>
            Dashboard
        </a>
        <a href="{{ route('logout') }}" class="flex items-center text-white hover:opacity-75 py-2 pl-4 nav-item">
            <i class="fas fa-sign-out-alt mr-3"></i>
            Log Out
        </a>
    </nav>
</header>
