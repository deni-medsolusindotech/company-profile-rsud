<a href="#" onclick="$('#select2').val('{{ $slot }}');@this.set('{{ $name }}','{{ $val }}')" @click="isOpen = !isOpen" {{ $attributes->merge(['class' => 'flex items-center p-2 text-sm text-gray-600 capitalize transition-colors duration-300 transform dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white']); }}>       
    <span class="mx-1">
        {{ $slot }}
    </span>
</a>