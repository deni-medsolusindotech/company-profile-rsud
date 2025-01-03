@php
    $pathArray = explode('/', request()->path());
    $link = '';
@endphp
<div class="bg-gray-200 dark:bg-gray-800">
    <div class="container flex items-center justify-start py-2 mx-3 overflow-x-auto whitespace-nowrap">
        <a wire:navigate href="/{{ $pathArray[0] }}" class="text-gray-600 dark:text-gray-200">
           <i class="text-2xl {{ $icon }}"></i> 
        </a>
        @foreach($pathArray as $segment)
            @php
                $link .= $segment.'/'; 
            @endphp
            <span class="mx-5 text-gray-500 dark:text-gray-300 rtl:-scale-x-100 text-2xl">
                <i class="w-5 h-5 bx bx-chevron-right" viewBox="0 0 20 20" fill="currentColor"></i>
            </span>
    
            <a wire:navigate href="/{{ $link }}" class="text-gray-600 dark:text-gray-200 hover:underline capitalize">
                {{ str($segment)->replace('-',' ') }}
            </a>
        @endforeach
    </div>
</div>