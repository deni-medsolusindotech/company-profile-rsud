<div x-data="{ isOpen: false }" class="relative ms-2">
    <button @click="isOpen = !isOpen" class="flex items-center text-sm text-gray-600 bg-white border border-transparent rounded-md focus:outline-none">
        <div class="ml-3">
            <h1 class="text-base font-semibold text-gray-700 capitalize">{{ auth()->user()->name }}</h1>
        </div>
    </button>
    <!-- Dropdown menu -->
    <div x-show="isOpen" @click.away="isOpen = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="absolute right-0 z-20 w-48 py-2 mt-2 bg-white rounded-md shadow-xl">
        <a href="{{ route('profile') }}" wire:navigate class="flex items-center p-3 text-sm text-gray-600 capitalize transition-colors duration-300 transform hover:bg-gray-100">
            <i class="text-lg bx bx-user"></i>
            <span class="ml-2">Profile</span>
        </a>
        <hr class="border-gray-200">
        <form method="POST" action="{{ route('logout') }}" class="hidden" id="logout">
            @csrf
        </form>
        <a href="#" onclick="document.getElementById('logout').submit()" class="flex items-center p-3 text-sm text-gray-600 capitalize transition-colors duration-300 transform hover:bg-gray-100">
            <i class="text-lg bx bx-log-out"></i>
            <span class="ml-2">Log Out</span>
        </a>
    </div>
</div>