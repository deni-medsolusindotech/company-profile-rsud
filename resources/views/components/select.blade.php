<div x-data="{ isOpen: false }"  class="{{ (isset($inputclass)) ? $inputclass : '' }} relative">
    <!-- Dropdown toggle button -->
   <x-label :name="$label"/>
    <input @click="isOpen = !isOpen" {{ $attributes->merge(['class' => 'relative']) }}  :placeholder="'pilih '.str($label)->lower()" class="relative z-10 " readonly id="select2" />
    <!-- Dropdown menu -->
    <div x-show="isOpen"
        @click.away="isOpen = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        class="absolute right-0 z-20 w-full py-2 mt-2 origin-top-right bg-white rounded-md shadow-xl dark:bg-gray-800"
    >
     {{ $slot }}
   
    </div>
</div>