<x-layouts.app>
    <div class="px-10">
        <div class="container mx-auto py-24">
            <div class="flex flex-wrap">
                <h2 class="w-full text-3xl md:text-4xl font-bold text-center">Pengaduan</h2>
                {{-- <p class="text-center w-full text-gray-500 font-semibold">For better services contact us today</p> --}}
            </div>

            <div class="flex justify-center w-full mt-10">

                <div>
                    <h3 class="text-2xl font-semibold mb-4">KRITIK, SARAN & PENGADUAN RSUD MALANGBONG</h3>
                    <form>
                        <div>
                            <input
                                class="appearance-none border w-full py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="username" type="text" placeholder="Nama*">
                            <input
                                class="appearance-none border w-full py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="username" type="email" placeholder="Email*">
                            <input
                                class="appearance-none border w-full py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="username" type="number" placeholder="Nomor Handphone / Whatsapp*">
                            <textarea placeholder="Pesan"
                                class="h-32 w-full appearance-none border py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                            <div class="flex justify-center">
                                <button class="bg-green-600 hover:bg-green-700 duration-150 text-white text-sm font-bold py-4 px-8">
                                    Kirim Pengaduan
                                </button>
                            </div>

                        </div>
                    </form>
                </div>


            </div>
        </div>
    </div>
    <!--//End Services -->
</x-layouts.app>
