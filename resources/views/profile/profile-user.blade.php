<div>
    <section class="px-6 mx-auto my-auto bg-white border rounded-md shadow-sm dark:bg-gray-800"> 
        <div class="flex justify-between p-1 mt-1 mb-3 text-sm font-semibold capitalize border-b-8 border-l border-r-8 mx-14 text-slate-700 border-slate-300">
           <p>Status  : {{ $old_user->status }}</p> 
           <p>updated : {{ $old_user->updated_at->format('d F Y') }}</p> 
           <p>created : {{ $old_user->created_at->format('d F Y') }}</p> 
        </div>
        <form wire:submit="save">
            <div class="flex gap-6 px-16 mt-4">
                <div class="w-3/4">
                    <div class="mb-2">
                        <label for="name" class="label">Nama</label>
                        <input type="text" id="name" class=" @error('user.name') inputinvalid @else input @enderror" wire:model="user.name">
                        @error('user.name') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                    </div>
                    <div class="mb-2">
                        <label for="email" class="label">Email</label>
                        <input type="email" id="email" class=" @error('user.email') inputinvalid @else input @enderror" wire:model="user.email">
                        @error('user.email') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                    </div>
                </div>
            
                <div class="hidden">
                    <input type="file" id="avatar" class=" @error('user.foto') inputfileinvalid @else inputfile @enderror " wire:model.live="newfoto">
                    
                    @error('foto') <p class="mt-3 text-xs text-red-400">{{ $message }}.</p> @enderror
                    
                </div>
               

            </div>
            
            
            
            <div class="flex justify-center px-16 mt-6 "> 
                <a href="/dashboard"  onclick="$(this).addClass('animate-click')" class="btncancel"> <i class="bx bx-x-circle"></i> Cancel</a>
                <button type="submit"  onclick="$(this).addClass('animate-click')" class="btn ms-2"> <i class="bx bx-save"></i> Edit Profile</button>
            </div>
        </form>
    </section>
</div>
