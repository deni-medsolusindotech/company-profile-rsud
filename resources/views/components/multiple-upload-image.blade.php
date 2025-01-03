<div class="mt-5 ">
    <label for="fotos" class="label mt-3">Photos</label>
    <input type="file" id="fotos" class=" @if($fotos) hidden @else @error('foto.*') inputfileinvalid @else inputfile @enderror @endif " wire:model="foto" multiple >
    @error('foto.*') <p class="mt-3 text-xs text-red-400">{{ $message }}</p> @enderror
   
    @if($fotos)

        <div class="grid grid-cols-3 gap-1 mt-4 border rounded-md py-2">
            @foreach ($fotos as $index => $f)
                <div class="relative min-w-32 max-w-48 scale-y-100">
                    <img src="{{ $f ? $f->temporaryUrl() : '' }}" class="w-full h-full border border-spacing-5 border-slate-500 rounded-md" alt="">
                    <button wire:click="removePhoto({{ $index }})" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full -mt-1 -mr-1 focus:outline-none">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
            @endforeach
            <div wire:loading wire:target="foto" class="content-center text-center min-w-32 max-w-48 scale-y-100">
                <i class="text-4xl bx bx-loader animate-spin"></i>
            </div>
            <label for="fotos" class="content-center text-center min-w-32 max-w-48 scale-y-100 text-green-500 border rounded-md border-green-400 cursor-pointer">
                    <i class="text-4xl bx bx-image-add "></i>
            </label>
        </div>
    @else
        <div wire:loading wire:target="foto" class="content-center text-center min-w-32 max-w-48 scale-y-100">
            <i class="text-4xl py-10  bx bx-loader animate-spin"></i>
        </div>
    @endif
   
</div>
