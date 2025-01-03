<div >
    <section class="p-6 mx-auto my-auto bg-white rounded-md border shadow-sm dark:bg-gray-800"> 
        <form wire:submit="save">
            <div class="mx-auto lg:max-w-xl mt-3">
                <div class="relative mb-2" x-data="{ isShow: true }">
                    <div  x-show="isShow">
                         <label for="lama" class="label"> Password </label>
                         <input type="password" id="lama" class=" @error('lama') inputinvalid @else input @enderror" autocomplete="off" wire:model="lama">
                         <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                             <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-outline"></i>
                         </span>
                    </div>
                    <div  x-show="!isShow">
                         <label for="lama" class="label"> Password </label>
                         <input type="text" id="lama" class=" @error('lama') inputinvalid @else input @enderror" wire:model="lama" autocomplete="off">
                         <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                             <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-off-outline"></i>
                         </span>
                     </div>
                     @error('lama') <p class="mt-3 text-xs text-red-400">{{ str($message)->replace('isian','isian password') }}.</p> @enderror
                 </div>
                <div class="relative mb-2" x-data="{ isShow: true }">
                   <div  x-show="isShow">
                        <label for="baru" class="label"> Password Baru</label>
                        <input type="password" id="baru" class=" @error('baru') inputinvalid @else input @enderror" autocomplete="off" wire:model="baru">
                        <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                            <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-outline"></i>
                        </span>
                   </div>
                   <div  x-show="!isShow">
                        <label for="baru" class="label"> Password Baru</label>
                        <input type="text" id="baru" class=" @error('baru') inputinvalid @else input @enderror" wire:model="baru" autocomplete="off">
                        <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                            <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-off-outline"></i>
                        </span>
                    </div>
                    @error('baru') <p class="mt-3 text-xs text-red-400">{{ str($message)->replace('isian','isian password') }}.</p> @enderror
                </div>

                <div class="relative mb-2" x-data="{ isShow: true }">
                    <div  x-show="isShow">
                         <label for="confirmation1" class="label">Konfirmasi Password</label>
                         <input type="password" id="confirmation1" class=" @error('confirmation') inputinvalid @else input @enderror" wire:model="confirmation" autocomplete="off">
                         <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                             <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-outline"></i>
                         </span>
                    </div>
                    <div  x-show="!isShow">
                         <label for="confirmation" class="label">Konfirmasi Password</label>
                         <input type="text" id="confirmation" class=" @error('confirmation') inputinvalid @else input @enderror" wire:model="confirmation" autocomplete="off">
                         <span class="absolute right-0 top-9 cursor-pointer" @click="isShow = !isShow">
                             <i class="mdi text-2xl mx-3 text-gray-700 dark:text-gray-600 mdi-eye-off-outline"></i>
                         </span>
                     </div>
                     @error('confirmation') <p class="mt-3 text-xs text-red-400">{{ str($message)->replace('isian','isian password') }}.</p> @enderror
                 </div>
            </div>
            
            
            
            <div class="flex justify-center mt-6"> 
                <button type="submit" class="btn"> <i class="bx bx-save"></i> Edit Password</button>
            </div>
        </form>
    </section>
    
</div>