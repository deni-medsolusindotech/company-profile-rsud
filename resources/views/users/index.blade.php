@slot('icon') bx bxs-user-detail @endslot
<div>
    <section class="container px-4 mx-auto">
        <div class="sm:flex sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-x-3">
                    <h2 class="text-lg font-medium text-gray-800 dark:text-white">List User</h2>
    
                    <span class="px-3 py-1 text-xs text-blue-600 bg-blue-100 rounded-full dark:bg-gray-800 dark:text-blue-400">{{ $users->count() }} </span>
                </div>
            </div>
    
            <div class="flex items-center mt-4 gap-x-3">
              
    
                <a wire:navigate onclick="$(this).addClass('animate-click')" href="{{ route('users.add') }}" class="flex items-center justify-center w-1/2 px-5 py-2 text-sm tracking-wide text-white transition-colors duration-200 bg-blue-500 rounded-lg shrink-0 sm:w-auto gap-x-2 hover:bg-blue-600 dark:hover:bg-blue-500 dark:bg-blue-600">
                    <i fill="none" class="mdi text-lg  mdi-plus-circle-outline p-0 m-0 font-sm"></i>
                    <span>Add User</span>
                </a>
            </div>
        </div>
    
        <div class="mt-6 md:flex md:items-center md:justify-between">
            <div class="inline-flex overflow-hidden bg-white border divide-x rounded-lg dark:bg-gray-900 rtl:flex-row-reverse dark:border-gray-700 dark:divide-gray-700">
                <button class="px-5 py-2 text-xs font-medium text-gray-600 transition-colors duration-200 bg-gray-100 sm:text-sm dark:bg-gray-800 dark:text-gray-300">
                    All
                </button>
    
                <button class="px-5 py-2 text-xs font-medium text-gray-600 transition-colors duration-200 sm:text-sm dark:hover:bg-gray-800 dark:text-gray-300 hover:bg-gray-100">
                    Hotel Admin
                </button>
    
                <button class="px-5 py-2 text-xs font-medium text-gray-600 transition-colors duration-200 sm:text-sm dark:hover:bg-gray-800 dark:text-gray-300 hover:bg-gray-100">
                    Najjo Admin
                </button>
            </div>
    
            <div class="relative flex items-center mt-4 md:mt-0">
                <span class="absolute">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mx-3 text-gray-400 dark:text-gray-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </span>
                <input type="text" oninput="@this.set('search',$(this).val())" placeholder="Search" class="block w-full py-1.5 pr-5 text-gray-700 bg-white border border-gray-200 rounded-lg md:w-80 placeholder-gray-400/70 pl-11 rtl:pr-11 rtl:pl-5 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-blue-300 focus:outline-none focus:ring focus:ring-opacity-40">
            </div>
        </div>
        
        <div class="flex flex-col mt-6">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden border border-gray-200 dark:border-gray-700 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-800">
                                <tr>
                                    <th scope="col" class="py-3.5 px-4 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                        <div class="flex items-center ms-12">
                                            <span>Name</span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-4 py-3.5 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                        <button class="flex items-center gap-x-2">
                                            <span>Status</span>
                                        </button>
                                    </th>
    
                                    <th scope="col" class="px-4 py-3.5 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">Email address</th>
                                    <th scope="col" class="px-4 py-3.5 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">Hotel Manage</th>
                                    
                                    
    
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-900">
                                @foreach ($users as $user)
                                    <tr  onclick="$(this).addClass('animate-click')" wire:loading.remove wire:target="search" wire:click="toUrl('/users/{{ $user->email }}/detail')" class="hover:bg-slate-200 transition-all duration-500 cursor-pointer">
                                        
                                        <td class="group px-4 py-4 text-sm font-medium text-gray-700 whitespace-nowrap ">
                                            <div class="inline-flex items-center gap-x-3">
                                                <div class="flex items-center gap-x-2 group">
                                                    <img class="object-cover @if($loop->last) group-hover:-translate-y-28   @endif @if($loop->first) group-hover:translate-y-28   @endif group-hover:shadow-2xl group-hover:scale-[600%] group-hover:rounded-sm group-hover:translate-x-36 transition-all duration-500  w-10 h-10 rounded-full" src="/assets/{{ isset($user->identify->foto) ? $user->identify->foto : 'img/logo.png '  }}" alt="">
                                                    <div>
                                                        <h2 class="font-medium text-gray-800 dark:text-white ">{{ $user->name }}</h2>
                                                        <p class="text-sm font-normal text-gray-600 dark:text-gray-400">{{ isset($user->identify->nomor_hp) ? $user->identify->nomor_hp : '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-300 whitespace-nowrap capitalize">{{ isset($user->status) ? $user->status : '' }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-300 whitespace-nowrap">{{ $user->email }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-300 whitespace-nowrap">{{ ($user->hotel) ? $user->hotel->name : 'No'  }}</td>
                                      
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div wire:loading wire:target="search" class="text-center border flex justify-center p-10 w-full">
                            <span class="text-5xl mx-auto  text-blue-500 ">                
                                <i class="bx bx-loader bx-spin"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-3">
            {{ $users->links() }}
        </div>
       
    </section>
    
</div>