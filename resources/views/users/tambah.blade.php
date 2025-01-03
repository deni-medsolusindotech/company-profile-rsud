<div class="mt-6">
    @slot('icon') bx bx-user @endslot
    @slot('select2') true @endslot

    <section class="p-6 mx-auto my-auto bg-white rounded-md border shadow-sm dark:bg-gray-800">
        <h2 class="text-lg font-semibold text-gray-700 capitalize dark:text-white">Add User</h2>   
        <form wire:submit="save">
            <div class="grid grid-cols-2 gap-6 mt-4 ">
                <div>
                    <label for="name" class="label">Nama</label>
                    <input type="text" id="name" class=" @error('user.name') inputinvalid @else input @enderror" wire:model="user.name">
                    @error('user.name') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>
                <div>
                    <label for="email" class="label">Email</label>
                    <input type="email" id="email" class=" @error('user.email') inputinvalid @else input @enderror" wire:model="user.email">
                    @error('user.email') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>
                
              
               
                <div class="relative" x-data="{ isShow: true }">
                   <div  x-show="isShow">
                        <label for="password" class="label"> Password</label>
                        <input type="password" id="password" class=" @error('user.password') inputinvalid @else input @enderror" autocomplete="off" wire:model="user.password">
                        <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                            <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-outline"></i>
                        </span>
                   </div>
                   <div  x-show="!isShow">
                        <label for="password" class="label"> Password</label>
                        <input type="text" id="password" class=" @error('user.password') inputinvalid @else input @enderror" wire:model="user.password" autocomplete="off">
                        <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                            <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-off-outline"></i>
                        </span>
                    </div>
                    @error('user.password') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>
                <div class="relative" x-data="{ isShow: true }">
                   <div  x-show="isShow">
                        <label for="password_confirmation1" class="label">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation1" class=" @error('user.password_confirmation') inputinvalid @else input @enderror" wire:model="user.password_confirmation" autocomplete="off">
                        <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                            <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-outline"></i>
                        </span>
                   </div>
                   <div  x-show="!isShow">
                        <label for="password_confirmation" class="label">Konfirmasi Password</label>
                        <input type="text" id="password_confirmation" class=" @error('user.password_confirmation') inputinvalid @else input @enderror" wire:model="user.password_confirmation" autocomplete="off">
                        <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                            <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-off-outline"></i>
                        </span>
                    </div>
                    @error('user.password_confirmation') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>
                <div>
                    <label for="nomor_hp" class="label">Nomor Hp</label>
                    <input type="text" id="nomor_hp" class=" @error('user.nomor_hp') inputinvalid @else input @enderror" wire:model="user.nomor_hp">
                    @error('user.nomor_hp') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>

                <div x-data="{ isOpen: false }"  class=" relative">
                    <!-- Dropdown toggle button -->
                    <label for="avatar" class="label">Status</label>
                    <input @click="isOpen = !isOpen" placeholder="pilih status" class="@error('user.status') inputinvalid @else input @enderror" class="relative z-10 " readonly id="select2" />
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
                    @foreach ($roles as $role)                    
                        <a href="#" onclick="$('#select2').val('{{ $role }}');@this.set('user.status','{{ $role }}')" @click="isOpen = !isOpen" class='flex items-center p-2 text-sm text-gray-600 capitalize transition-colors duration-300 transform dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white'>       
                            <span class="mx-1">
                                {{ $role }}
                            </span>
                        </a>
                    @endforeach
                   
                    </div>
                    @error('user.status') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>
               

                <div class="">
                    <label for="avatar" class="label">Foto</label>
                    <input type="file" id="avatar" class=" @error('user.foto') inputfileinvalid @else inputfile @enderror " wire:model.live="foto">
                    
                    @error('foto') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                    
                    @if ($foto && !isset($errors->all()['foto']))
                        <div class="relative h-full  w-full">
                            <img src="{{ $foto->temporaryUrl() }}" alt="" class="min-w-40 max-w-full max-h-full border rounded-xl mt-1 border-slate-700 shadow-sm border-spacing-4 absolute left-0">
                        </div>
                    @endif
                </div>
                @if ($user->status != 'najjo admin')
                    
                <div x-data="{ isOpen: false }"  class=" relative">
                    <!-- Dropdown toggle button -->
                    <label for="avatar" class="label">Hotel Manage</label>
                    <input @click="isOpen = !isOpen" placeholder="pilih hotel" class="@error('user.statushotel') inputinvalid @else input @enderror" class="relative z-10 " readonly id="userstatushotel" />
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
                    @foreach ($hotels as $hotel)                    
                        <a href="#" onclick="$('#userstatushotel').val('{{ $hotel }}');@this.set('user.statushotel','{{ $hotel }}')" @click="isOpen = !isOpen" class='flex items-center p-2 text-sm text-gray-600 capitalize transition-colors duration-300 transform dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white'>       
                            <span class="mx-1">
                                {{ $hotel }}
                            </span>
                        </a>
                    @endforeach
                   
                    </div>
                    @error('user.statushotel') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                </div>
                @endif

            

            </div>
            
            
            
            <div class="flex justify-end mt-6"> 
                <a onclick="$(this).addClass('animate-click')" wire:navigate href="/users" type="submit" class="btncancel me-2">  Cancel</a>
                <button onclick="$(this).addClass('animate-click')" type="submit" class="btn"> <i class="bx bx-save"></i> Save</button>
            </div>
        </form>
    </section>
    

</div>
