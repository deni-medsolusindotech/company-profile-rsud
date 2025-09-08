<div>
    <div class="px-10">
        <div class="container py-24 mx-auto">
            <div class="flex flex-wrap">
                <h2 class="w-full text-3xl font-bold text-center md:text-4xl">Pengaduan</h2>
                {{-- <p class="w-full font-semibold text-center text-gray-500">For better services contact us today</p> --}}
            </div>

            <div class="flex justify-center w-full mt-10">
                @if ($step == 'complete')

                    <div>
                        <div class="flex items-center justify-between p-10 bg-white rounded-lg shadow">
                            <div>
                                <svg class="w-20 h-20 mx-auto mb-4 text-green-500" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>

                                <h2 class="mb-4 text-2xl font-bold text-center text-gray-800">Pengaduan Berhasil
                                    Di Kirim</h2>

                                <div class="mb-8 text-gray-600">
                                    Terimakasih , Sudah Melakukan Pengaduan Online Ke RSUD
                                    Malangbong.
                                </div>

                                <a href="/"
                                    class="block w-40 px-5 py-2 mx-auto font-medium text-center text-gray-600 bg-white border rounded-lg shadow-sm focus:outline-none hover:bg-gray-100">
                                    Ke Beranda</a>
                            </div>
                        </div>
                    </div>
                @else
                <div>
                    <h3 class="mb-4 text-2xl font-semibold">KRITIK, SARAN & PENGADUAN RSUD MALANGBONG</h3>
                    <form wire:submit.prevent="kirimPengaduan">
                        <div>
                            <input wire:model="nama"
                                class="w-full px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"
                                id="username" type="text" placeholder="Nama*">
                            <input wire:model="email"
                                class="w-full px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"
                                id="username" type="email" placeholder="Email*">
                            <input wire:model="nomor_hp" 
                                class="w-full px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"
                                id="username" type="number" placeholder="Nomor Handphone / Whatsapp*">
                            <textarea placeholder="Pesan" wire:model="pesan"
                                class="w-full h-32 px-4 py-4 mb-4 leading-tight text-gray-700 border appearance-none focus:outline-none focus:shadow-outline"></textarea>
                            <div class="flex justify-center">
                                <a href="/" class="px-8 py-4 text-sm font-bold text-white duration-150 bg-red-600 me-5 hover:bg-red-700">
                                    Kembali
                                </a>
                                <button type="submit" class="px-8 py-4 text-sm font-bold text-white duration-150 bg-green-600 hover:bg-green-700">
                                    Kirim Pengaduan
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
                @endif

            </div>
        </div>
    </div>
    <!--//End Services -->
</div>
