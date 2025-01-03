@slot('icon') bx bx-user @endslot
@php
    $active = 'mouse-pointer inline-flex items-center h-12 px-2 py-2 text-center text-gray-700 border border-b-0  border-gray-300 sm:px-4 dark:border-gray-500 rounded-t-md -px-1 dark:text-white whitespace-nowrap focus:outline-none';
    $unactive = 'mouse-pointer inline-flex items-center h-12 px-2 py-2 text-center text-gray-700 bg-transparent hover:border-b border-gray-300 sm:px-4 dark:border-gray-500 -px-1 dark:text-white whitespace-nowrap cursor-base focus:outline-none hover:border-gray-400 dark:hover:border-gray-300';
@endphp
<div class="justify-center w-full flex-inline ">
    <div class="overflow-x-auto whitespace-nowrap">
        <a wire:navigate href="?page=user" class="{{ ($page == 'user') ? $active : $unactive }}">
           <i class="text-xl bx bx-user-circle"></i>
            <span class="mx-1 text-sm sm:text-base">
                Profile
            </span>
        </a>
    
        <a wire:navigate href="?page=password" class="{{ ($page == 'password') ? $active : $unactive }}">
            <i class="text-xl mdi mdi-form-textbox-password"></i>
    
            <span class="mx-1 text-sm sm:text-base">
                Password
            </span>
        </a>
    
       
    </div>
    <div class="">
    @if ($page == 'user')
        @livewire('profile.profile-user')
    @elseif ($page == 'password')
        @livewire('profile.profile-password')
    @endif
        
    </div>
</div>
