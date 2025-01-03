@php
    $url = explode('/',request()->path());
@endphp

<li class="mt-3">
    <a wire:navigate x-show="isOpen" onclick="$(this).addClass('animate-click');loading()" {{ $attributes }} class="{{ (request()->fullUrlIs(url($href)) || '/'.$url[0] == $href ) ? ' bg-gradient-to-r from-green-600 via-green-500 to-green-700 text-gray-200 ' : '' }} {{ isset($color) ? 'text-'.$color : 'text-gray-200' }} flex items-center  p-2   hover:scale-110 duration-500 hover:bg-gradient-to-r from-green-600 via-green-500 to-green-700 text-gray-200 whitespace-nowrap rounded ">
        <i class='{{ $icon }} text-2xl border rounded-full p-2 {{ isset($color) ? 'border-'.$color : 'border-gray-200 ' }}'></i>
        <span  class="ml-3">{{ $slot }}</span>
    </a>
    <a x-show="!isOpen" {{ $attributes }} class="{{ (request()->fullUrlIs(url($href)) || '/'.$url[0] == $href ) ? ' ' : '' }} {{ isset($color) ? 'text-'.$color : 'text-gray-200' }} bg-gradient-to-r from-green-600 to-green-700 flex items-center  p-1 hover:bg-gray-200 hover:text-gray-800 hover:border-gray-800  bg-gray-800  rounded-full  ">
        <i class="{{ $icon }} text-2xl rounded-full p-3 {{ (request()->fullUrlIs(url($href)) || '/'.$url[0] == $href ) ?'bg-gradient-to-r from-green-600 to-green-700  '  : 'bg-gray-800  border-gray-800  border '}}  {{ isset($color) ? 'border-'.$color : '' }}"></i>
    </a>
</li>