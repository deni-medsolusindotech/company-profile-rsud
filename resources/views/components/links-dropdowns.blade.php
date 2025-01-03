<li class="relative" x-data="{ isOpenSublink: false }">
    <a href="#"  @click="isOpenSublink = !isOpenSublink"  class="hover:scale-[110%] trasition-all duration-200 block py-2 px-3 text-white bg-green-700 rounded md:text-black md:bg-transparent md:p-0 md:dark:text-green-500" aria-current="page">{{ $attributes['name'] }}</a>
    <div x-show="isOpenSublink"
    @click.away="isOpenSublink = false"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-90"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-90" class="md:absolute  z-20 min-w-80 mt-2 origin-bottom-left bg-white px-2 py-2 shadow-xl">
    {{ $slot }}
    </div>
  </li>