<div x-data="{ isOpen: false }" class="ms-auto">
    <!-- Dropdown toggle button -->
    <button @click="isOpen = !isOpen" class="relative z-30 block p-2 text-gray-700 bg-white border border-transparent rounded-md dark:text-white focus:border-blue-500 focus:ring-opacity-40 dark:focus:ring-opacity-40 focus:ring-blue-300 dark:focus:ring-blue-400 focus:ring dark:bg-gray-800 focus:outline-none">
        <i class="w-5 h-5 dripicons-bell text-lg text-gray-800 dark:text-white"></i>
    </button>

    <!-- Dropdown menu -->
    <div x-show="isOpen" 
        @click.away="isOpen = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90" 
        class="absolute right-2 z-50 min-w-[500px] mt-2 overflow-hidden origin-top-right bg-white rounded-md shadow-lg sm:w-80 dark:bg-gray-800"
    >
        <div class="py-2 ">
            <a href="#" class="flex  border-t items-center px-4 py-3 -mx-2 transition-colors duration-300 transform border-b border-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700 dark:border-gray-700">
                <img class="flex-shrink-0 object-cover w-8 h-8 mx-1 rounded-full" src="/assets/img/logo.png" alt="avatar" />
                <p class="mx-2  text-sm text-gray-600 dark:text-white"><span class="font-bold" href="#">Sara Salah</span> replied on the <span class="text-blue-500 hover:underline" href="#">Upload Image</span> artical . 2m</p>
            </a>
           
        </div>
        <a href="#" class="block py-2 font-bold text-center text-white bg-gray-800 dark:bg-gray-700 hover:underline">See all notifications</a>
    </div>
</div>