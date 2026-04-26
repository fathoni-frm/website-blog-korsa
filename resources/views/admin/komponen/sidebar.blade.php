<aside class="relative bg-green-400 h-screen w-64 hidden sm:block shadow-xl">
    <div class="p-6">
        <a class="text-white text-3xl font-semibold uppercase">{{ Auth::user()->name }}</a>
    </div>
    <nav class="text-white text-base font-semibold pt-3">
        <a href="{{ route('dashboard') }}" class="{{ $title === 'Dashboard' ? 'text-white' : '' }} flex items-center text-gray-300 py-4 pl-6 nav-item hover:opacity-75">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Dashboard
        </a>
        <button type="button" class="{{ $title === 'Artikel' ? 'text-white' : '' }} flex items-center text-gray-300 hover:opacity-75 py-4 pl-6" aria-controls="dropdown-2" data-collapse-toggle="dropdown-2">
            <i class="fas fa-sticky-note mr-3"></i>
            <span sidebar-toggle-item>Artikel</span>
            <svg sidebar-toggle-item class="w-6 h-6 justify-self-end" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                    clip-rule="evenodd"></path>
            </svg>
        </button>
        <ul id="dropdown-2" class="hidden py-2 space-y-2 ">
            <li>
                <a href="{{ route('artikel.index') }}"
                    class="flex items-center w-full p-2 text-gray-300 transition duration-75 rounded-lg pl-11 group hover:opacity-75">List Artikel</a>
            </li>
            <li>
                <a href="{{ route('artikel.create') }}"
                    class="flex items-center w-full p-2 text-gray-300 transition duration-75 rounded-lg pl-11 group hover:opacity-75">Tambah Artikel</a>
            </li>
        </ul>
        @can('admin')
        <a href="{{ route('kategori.index') }}" class="{{ $title === 'Kategori' ? 'text-white' : '' }} flex items-center text-gray-300 py-4 pl-6 nav-item hover:opacity-75">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Kategori
        </a>
        <a href="{{ route('editor.index') }}" class="{{ $title === 'Editor' ? 'text-white' : '' }} flex items-center text-gray-300 py-4 pl-6 nav-item hover:opacity-75">
            <i class="fas fa-tachometer-alt mr-3"></i>
            List Editor
        </a>
        @endcan
    </nav>
</aside>