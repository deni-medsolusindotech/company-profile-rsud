@slot('icon') bx bx-chat @endslot
<div>
    <h3 class="mb-4 text-2xl font-semibold">UPDATE & EDIT BERITA </h3>
    <form wire:submit.prevent="tambah">
        <div>
            <input wire:model="judul"
                class="w-full px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"
                id="username" type="text" placeholder="Judul*">
            <input wire:model="gambar" 
                class="w-full px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"
                id="username" type="file" placeholder="Gambar*">
            <textarea placeholder="isi" wire:model="isi"
                class="w-full h-32 px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"></textarea>
            <div class="flex justify-center">
                <a href="/" class="px-8 py-4 text-sm font-bold text-white duration-150 bg-red-600 me-5 hover:bg-red-700">
                    Edit
                </a>
                <button type="submit" class="px-8 py-4 text-sm font-bold text-white duration-150 bg-green-600 hover:bg-green-700">
                    Update
                </button>
            </div>

        </div>
    </form>
</div>