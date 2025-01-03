<div>
    <div class="antialiased bg-gray-200 sans-serif">
        <div>
            <div class="max-w-full px-2 py-10 mx-auto ">
                @if ($errors->any())
                    @foreach ($errors->all() as $index => $error)
                        <div x-data="{ show{{ $index }}: true }" x-show="show{{ $index }}" id="alert-{{ $index }}"
                            class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
                            role="alert">
                            <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                            </svg>
                            <span class="sr-only">Info</span>
                            <div class="text-sm font-medium ms-3">
                                {{ $error }}
                            </div>
                            <button @click="show{{ $index }} = false" type="button"
                                class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8 dark:bg-gray-800 dark:text-red-400 dark:hover:bg-gray-700"
                                data-dismiss-target="#alert-2" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                @endif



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

                                <h2 class="mb-4 text-2xl font-bold text-center text-gray-800">Survey Kepuasan Berhasil
                                    DiIsi</h2>

                                <div class="mb-8 text-gray-600">
                                    Terimakasih , sudah meluangkan waktu anda untuk mengisi survey kepuasan RSUD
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
                        <!-- Top Navigation -->
                        <div class="py-4 border-b-2">
                            <div class="mb-1 text-xs font-bold leading-tight tracking-wide text-gray-500 uppercase"
                                x-text="`Langkah Ke: {{ $page }}     Dari 11 Langkah`"></div>
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center md:w-64">
                                    <div class="w-full mr-2 bg-white rounded-full">
                                        <div class="h-2 text-xs leading-none text-center text-white bg-green-500 rounded-full"
                                            :style="'width: ' + parseInt({{ $page }} / 11 * 100) + '%'"></div>
                                    </div>
                                    <div class="w-10 text-xs text-gray-600"
                                        x-text="parseInt({{ $page }} / 11 * 100) +'%'">
                                    </div>
                                </div>
                                <div class="flex-1">
                                    @if ($page == 1)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">Data Responden
                                            </div>
                                        </div>
                                    @elseif ($page == 2)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">Status Identitas
                                                Pengisi</div>
                                        </div>
                                    @elseif ($page == 3)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                    kesesuaian persyaratan
                                                    pelayanan dengan jenis pelayanan di RSUD Malangbong </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 4)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pemahaman Bapak/Ibu/Sdr tentang
                                                    kemudahan prosedur pelayanan
                                                    di Unit Ini. </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 5)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">

                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                    kecepatan waktu dalam
                                                    memberikan pelayanan di Unit Ini. </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 6)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                    kewajaran biaya/tarif dalam
                                                    pelayanan. </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 7)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                    kesesuaian hasil pelayanan
                                                    antara tercantum dalam standar pelayanan dengan hasil yang
                                                    diberikan. </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 8)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                    kompetensi/kemampuan petugas
                                                    dalam pelayanan. </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 9)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr, perilaku
                                                    petugas dalam pelayanan
                                                    terkait kesopanan dan keramahan. </p>
                                            </div>
                                        </div>
                                    @elseif ($page == 10)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                    penanganan pengaduan pengguna
                                                    layanan.</p>
                                            </div>
                                        </div>
                                    @elseif ($page == 11)
                                        <div>
                                            <div class="text-lg font-bold leading-tight text-gray-700">
                                                <div class="p-3">
                                                    <p class="p-3 font-bold">Bagaimana Pendapat Bapak/Ibu/Sdr tentang
                                                        kualitas sarana dan prasarana
                                                        di RSUD malangbong </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </div>
                        </div>
                        <div class="py-10">
                            @if ($page == 1)
                                <div class="flex justify-center">
                                    <div
                                        class="h-full bg-gradient-to-tl from-green-500 via-green-700 to-green-800 rounded-xl w-[80%] lg:w-[270px] shadow-lg">
                                        <h5 class="p-3 text-xl font-bold text-center text-white border-b border-white">
                                            Data
                                            Responden</h5>
                                        <div class="relative mx-3 my-10 shadow">
                                            <input type="text" id="input"
                                                class="w-full h-10 text-center text-gray-900 text-green-700 placeholder-transparent transition-all duration-700 border-b-2 border-gray-300 peer focus:scale-110 rounded-xl focus:outline-none focus:border-green-500"
                                                placeholder=" " wire:model="no_rekam_medik" required
                                                autocomplete="off" />
                                            <label for="input"
                                                class="absolute left-[20%] -top-3.5 text-gray-500 text-sm transition-all duration-700 transdiv peer-placeholder-shown:top-2 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:-top-6 peer-focus:text-sm peer-focus:text-white">
                                                Nomor Rekam Medik
                                            </label>
                                        </div>
                                        <div class="flex justify-center px-3 pb-10 shadow">
                                            <button type="submit"
                                                class="w-full px-2 py-1 bg-white border border-white rounded-xl">Cari</button>
                                        </div>


                                    </div>
                                </div>
                            @elseif ($page == 2)
                                <div class="flex justify-center">
                                    <div class="flex items-center justify-center w-full mt-2">
                                        <div
                                            class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-full lg:w-[270px] shadow-lg p-1">
                                            <div class="p-3">
                                                <h5>Hubungan Dengan Pasien</h5>

                                            </div>
                                            <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                <nav class="flex min-w-[240px] flex-col gap-1">
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="react-vertical"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label class="relative flex items-center cursor-pointer"
                                                                    for="react-vertical">
                                                                    <input wire:model="hubungan_dengan_pasien"
                                                                        type="radio" value="diri_sendiri"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="react-vertical" checked />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="react-vertical">
                                                                    Diri Sendiri
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="vue-vertical"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="vue-vertical">
                                                                    <input wire:model="hubungan_dengan_pasien"
                                                                        type="radio" value="keluarga_pasien"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="vue-vertical" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="vue-vertical">
                                                                    Keluarga Pasien
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="svelte-vertical"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="svelte-vertical">
                                                                    <input wire:model="hubungan_dengan_pasien"
                                                                        type="radio" value="penanggung_jawab"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="svelte-vertical" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="svelte-vertical">
                                                                    Penanggung Jawab Pasien
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>

                                                </nav>
                                            </div>
                                            <div class="p-3">
                                                <h5>Usia</h5>

                                                <input type="number" required class="input" wire:model="usia"
                                                    placeholder="Usia" id="usia">
                                            </div>

                                            <div class="p-3">
                                                <h5>Jenis Kelamin</h5>

                                            </div>
                                            <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                <nav class="flex min-w-[240px] flex-col gap-1">
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="laki-laki"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="laki-laki">
                                                                    <input wire:model="jenis_kelamin" type="radio"
                                                                        value="laki-laki"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="laki-laki" checked />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="laki-laki">
                                                                    Laki-laki
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="perempuan"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="perempuan">
                                                                    <input wire:model="jenis_kelamin" type="radio"
                                                                        value="perempuan"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="perempuan" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="perempuan">
                                                                    Perempuan
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </nav>
                                            </div>
                                            <div class="p-3">
                                                <h5>Pendidikan Terakhir</h5>

                                            </div>
                                            <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                <nav class="flex min-w-[240px] flex-col gap-1">
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="sd"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="sd">
                                                                    <input wire:model="pendidikan" type="radio"
                                                                        value="SD/MI/Sederajat"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="sd" checked />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="sd">
                                                                    SD/MI/Sederajat
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="smp"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="smp">
                                                                    <input wire:model="pendidikan" type="radio"
                                                                        value="SMP/SLTP/MTs/Sederajat"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="smp" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="smp">
                                                                    SMP/SLTP/MTs/Sederajat
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="sma"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="sma">
                                                                    <input wire:model="pendidikan" type="radio"
                                                                        value="SMA/SMK/SLTA/MA/Sederajat"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="sma" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="sma">
                                                                    SMA/SMK/SLTA/MA/Sederajat
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="s1"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="s1">
                                                                    <input wire:model="pendidikan" type="radio"
                                                                        value="S1/D4/Sederajat"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="s1" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="s1">
                                                                    S1/D4/Sederajat
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="s2"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="s2">
                                                                    <input wire:model="pendidikan" type="radio"
                                                                        value="S2/Profesi/Sederajat"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="s2" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="s2">
                                                                    S2/Profesi/Sederajat
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="s3"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="s3">
                                                                    <input wire:model="pendidikan" type="radio"
                                                                        value="S3/Sederajat"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="s3" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="s3">
                                                                    S3/Sederajat
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </nav>
                                            </div>
                                            <div class="p-3">
                                                <h5>Pekerjaan Utama</h5>
                                            </div>
                                            <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                <nav class="flex min-w-[240px] flex-col gap-1">
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="pns"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="pns">
                                                                    <input wire:model="pekerjaan" type="radio"
                                                                        value="pns"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="pns" checked />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="pns">
                                                                    PNS
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="tni"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="tni">
                                                                    <input wire:model="pekerjaan" type="radio"
                                                                        value="tni"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="tni" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="tni">
                                                                    TNI
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="polri"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="polri">
                                                                    <input wire:model="pekerjaan" type="radio"
                                                                        value="polri"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="polri" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="polri">
                                                                    POLRI
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="swasta"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="swasta">
                                                                    <input wire:model="pekerjaan" type="radio"
                                                                        value="swasta"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="swasta" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="swasta">
                                                                    Swasta
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="wirausaha"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="wirausaha">
                                                                    <input wire:model="pekerjaan" type="radio"
                                                                        value="wirausaha"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="wirausaha" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="wirausaha">
                                                                    Wirausaha
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div role="button"
                                                        class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                        <label for="lainnya"
                                                            class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                            <div class="inline-flex items-center">
                                                                <label
                                                                    class="relative flex items-center cursor-pointer"
                                                                    for="lainnya">
                                                                    <input wire:model="pekerjaan" type="radio"
                                                                        value="lainnya"
                                                                        class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                        id="lainnya" />
                                                                    <span
                                                                        class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                </label>
                                                                <label
                                                                    class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                    for="lainnya">
                                                                    Lainnya
                                                                </label>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </nav>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @elseif ($page == 3)
                                <div class="flex justify-center">

                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_sesuai">
                                                                        <input wire:model="u1" value="1"
                                                                            type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_sesuai" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_sesuai">
                                                                        Tidak Sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_sesuai">
                                                                        <input wire:model="u1" value="2"
                                                                            type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_sesuai" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_sesuai">
                                                                        Kurang Sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sesuai">
                                                                        <input wire:model="u1" value="3"
                                                                            type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sesuai" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sesuai">
                                                                        Sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_sesuai">
                                                                        <input wire:model="u1" value="4"
                                                                            type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_sesuai" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_sesuai">
                                                                        Sangat Sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>

                                </div>
                            @elseif ($page == 4)
                                <div class="flex justify-center">
                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_mudah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_mudah">
                                                                        <input wire:model="u2" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_mudah" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_mudah">
                                                                        Tidak Mudah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_mudah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_mudah">
                                                                        <input wire:model="u2" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_mudah" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_mudah">
                                                                        Kurang Mudah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="mudah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="mudah">
                                                                        <input wire:model="u2" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="mudah" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="mudah">
                                                                        Mudah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_mudah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_mudah">
                                                                        <input wire:model="u2" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_mudah" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_mudah">
                                                                        Sangat Mudah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 5)
                                <div class="flex justify-center">

                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_cepat"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_cepat">
                                                                        <input wire:model="u3" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_cepat" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_cepat">
                                                                        Tidak Cepat
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_cepat"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_cepat">
                                                                        <input wire:model="u3" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_cepat" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_cepat">
                                                                        Kurang Cepat
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="cepat"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="cepat">
                                                                        <input wire:model="u3" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="cepat" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="cepat">
                                                                        Cepat
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_cepat"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_cepat">
                                                                        <input wire:model="u3" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_cepat" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_cepat">
                                                                        Sangat Cepat
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 6)
                                <div class="flex justify-center">

                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_wajar"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_wajar">
                                                                        <input wire:model="u4" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_wajar" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_wajar">
                                                                        Tidak wajar
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_wajar"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_wajar">
                                                                        <input wire:model="u4" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_wajar" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_wajar">
                                                                        Kurang wajar
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="wajar"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="wajar">
                                                                        <input wire:model="u4" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="wajar" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="wajar">
                                                                        wajar
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_wajar"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_wajar">
                                                                        <input wire:model="u4" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_wajar" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_wajar">
                                                                        Sangat wajar
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 7)
                                <div class="flex justify-center">


                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_sesuai">
                                                                        <input wire:model="u5" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_sesuai" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_sesuai">
                                                                        Tidak sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_sesuai">
                                                                        <input wire:model="u5" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_sesuai" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_sesuai">
                                                                        Kurang sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sesuai">
                                                                        <input wire:model="u5" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sesuai" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sesuai">
                                                                        sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_sesuai"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_sesuai">
                                                                        <input wire:model="u5" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_sesuai" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_sesuai">
                                                                        Sangat sesuai
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 8)
                                <div class="flex justify-center">


                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_kompeten"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_kompeten">
                                                                        <input wire:model="u6" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_kompeten" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_kompeten">
                                                                        Tidak kompeten
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_kompeten"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_kompeten">
                                                                        <input wire:model="u6" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_kompeten" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_kompeten">
                                                                        Kurang kompeten
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kompeten"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kompeten">
                                                                        <input wire:model="u6" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kompeten" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kompeten">
                                                                        kompeten
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_kompeten"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_kompeten">
                                                                        <input wire:model="u6" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_kompeten" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_kompeten">
                                                                        Sangat kompeten
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 9)
                                <div class="flex justify-center">


                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_sopan_dan_ramah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_sopan_dan_ramah">
                                                                        <input wire:model="u7" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_sopan_dan_ramah" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_sopan_dan_ramah">
                                                                        Tidak sopan dan ramah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_sopan_dan_ramah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_sopan_dan_ramah">
                                                                        <input wire:model="u7" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_sopan_dan_ramah" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_sopan_dan_ramah">
                                                                        Kurang sopan dan ramah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sopan_dan_ramah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sopan_dan_ramah">
                                                                        <input wire:model="u7" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sopan_dan_ramah" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sopan_dan_ramah">
                                                                        sopan dan ramah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_sopan_dan_ramah"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_sopan_dan_ramah">
                                                                        <input wire:model="u7" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_sopan_dan_ramah" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_sopan_dan_ramah">
                                                                        Sangat sopan dan ramah
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 10)
                                <div class="flex justify-center">


                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">
                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="tidak_ada"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="tidak_ada">
                                                                        <input wire:model="u8" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="tidak_ada" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="tidak_ada">
                                                                        Tidak ada
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="ada_tetapi_tidak_berfungsi"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="ada_tetapi_tidak_berfungsi">
                                                                        <input wire:model="u8" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="ada_tetapi_tidak_berfungsi" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="ada_tetapi_tidak_berfungsi">
                                                                        Ada Tetapi tidak berfungsi
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="berfungsi_kurang_maksimal"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="berfungsi_kurang_maksimal">
                                                                        <input wire:model="u8" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="berfungsi_kurang_maksimal" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="berfungsi_kurang_maksimal">
                                                                        berfungsi kurang maksimal
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="dikelola_dengan_baik"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="dikelola_dengan_baik">
                                                                        <input wire:model="u8" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="dikelola_dengan_baik" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="dikelola_dengan_baik">
                                                                        Dikelola dengan baik
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($page == 11)
                                <div class="flex justify-center">

                                    <div
                                        class="h-full bg-gradient-to-tl from-green-100 via-green-200 to-green-300 rounded-xl w-[80%] lg:w-[270px] shadow-lg p-3">
                                        <div class="relative flex flex-col bg-white shadow rounded-xl">
                                            <nav class="flex min-w-[240px] flex-col gap-1">


                                                <div class="relative flex flex-col bg-white shadow rounded-xl">
                                                    <nav class="flex min-w-[240px] flex-col gap-1">
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="buruk"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="buruk">
                                                                        <input wire:model="u9" value="1" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="buruk" checked />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="buruk">
                                                                        Buruk
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="kurang_baik"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="kurang_baik">
                                                                        <input wire:model="u9" value="2" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="kurang_baik" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="kurang_baik">
                                                                        Kurang baik
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="baik"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="baik">
                                                                        <input wire:model="u9" value="3" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="baik" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="baik">
                                                                        baik
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div role="button"
                                                            class="flex items-center w-full p-0 transition-all rounded-lg hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                                                            <label for="sangat_baik"
                                                                class="flex items-center w-full px-3 py-2 cursor-pointer">
                                                                <div class="inline-flex items-center">
                                                                    <label
                                                                        class="relative flex items-center cursor-pointer"
                                                                        for="sangat_baik">
                                                                        <input wire:model="u9" value="4" type="radio"
                                                                            class="w-5 h-5 transition-all border rounded-full appearance-none cursor-pointer peer border-slate-300 checked:border-slate-400"
                                                                            id="sangat_baik" />
                                                                        <span
                                                                            class="absolute w-3 h-3 transition-opacity duration-200 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-0 transdiv bg-slate-800 peer-checked:opacity-100 top-1/2 left-1/2"></span>
                                                                    </label>
                                                                    <label
                                                                        class="ml-2 text-sm cursor-pointer text-slate-600"
                                                                        for="sangat_baik">
                                                                        Sangat Baik
                                                                    </label>
                                                                </div>
                                                            </label>
                                                        </div>

                                                    </nav>

                                                </div>
                                        </div>
                                    </div>

                                </div>
                            @endif
                        </div>
                        <!-- / Step Content -->
                    </div>

                @endif
            </div>

            <!-- Bottom Navigation -->
            <div class="fixed bottom-0 left-0 right-0 py-5 bg-white shadow-md">
                <div class="max-w-3xl px-4 mx-auto">
                    <div class="flex justify-between">

                        <div class="w-1/2">
                            @if ($page > 2)
                                <button type="button" wire:click="$set('page',{{ $page }} - 1)"
                                    class="w-32 px-5 py-2 font-medium text-center text-gray-600 bg-white border rounded-lg shadow-sm focus:outline-none hover:bg-gray-100">Sebelumnya</button>
                            @endif
                        </div>

                        <div class="w-1/2 text-right">
                            @if ($page < 11)
                                <button type="button" wire:click="selanjutnya"
                                    class="w-32 px-5 py-2 font-medium text-center text-white bg-blue-500 border border-transparent rounded-lg shadow-sm focus:outline-none hover:bg-blue-600">Selanjutnya</button>
                            @else
                                <button type="button" wire:click="save"
                                    class="w-32 px-5 py-2 font-medium text-center text-white bg-green-500 border border-transparent rounded-lg shadow-sm focus:outline-none hover:bg-green-600">Selesai</button>
                            @endif
                            {{-- <button type="submit" @click="step = 'complete'" x-show="step === 11"
                                class="w-32 px-5 py-2 font-medium text-center text-white bg-green-500 border border-transparent rounded-lg shadow-sm focus:outline-none hover:bg-green-600">Selesai</button> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- @push('script')
        <script>
            function app() {
                return {
                    step: 1,
                    passwordStrengthText: '',
                    togglePassword: false,

                    image: 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAAAAAAAD/4QBCRXhpZgAATU0AKgAAAAgAAYdpAAQAAAABAAAAGgAAAAAAAkAAAAMAAAABAAAAAEABAAEAAAABAAAAAAAAAAAAAP/bAEMACwkJBwkJBwkJCQkLCQkJCQkJCwkLCwwLCwsMDRAMEQ4NDgwSGRIlGh0lHRkfHCkpFiU3NTYaKjI+LSkwGTshE//bAEMBBwgICwkLFQsLFSwdGR0sLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLCwsLP/AABEIAdoB2gMBIgACEQEDEQH/xAAfAAABBQEBAQEBAQAAAAAAAAAAAQIDBAUGBwgJCgv/xAC1EAACAQMDAgQDBQUEBAAAAX0BAgMABBEFEiExQQYTUWEHInEUMoGRoQgjQrHBFVLR8CQzYnKCCQoWFxgZGiUmJygpKjQ1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4eLj5OXm5+jp6vHy8/T19vf4+fr/xAAfAQADAQEBAQEBAQEBAAAAAAAAAQIDBAUGBwgJCgv/xAC1EQACAQIEBAMEBwUEBAABAncAAQIDEQQFITEGEkFRB2FxEyIygQgUQpGhscEJIzNS8BVictEKFiQ04SXxFxgZGiYnKCkqNTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqCg4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2dri4+Tl5ufo6ery8/T19vf4+fr/2gAMAwEAAhEDEQA/APTmZsnmk3N60N1NJTELub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lFAC7m9aNzetJRQAu5vWjc3rSUUALub1o3N60lJQA7c3rSbm9aSigBdzetG4+tJRQAZPrRuPrSUUALub1/lRub1pKSgBdzUbm9aSigBdzetG5vX+VJSUALub1/lUu5qhqXj1oAG6mkpW6mkoAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooASiiigAooooAKSiigAooo+lACUZoooAKKKSgAo/rRSUALUlRVJz60AObqaSlbqaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkoooAKKKKACiikoAKSlooASiiigA+lHpRQaACkoooATmilpPegBP/ANdS5HrUdSfL7UAObqaSlbqaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKSiigAooooAKKKKAEooooASij60UAFFFHpQAUmaKPxoAKSlpPWgA/wAmk/pS/Sk47dqADpUvPvUXrUn4H8qAHt1NJSt1NJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFISFBJIAHUk4FAC0VTlv4EyEBc+3C/nVSS9uX6MEHonX8zQBrEqvLEAe5A/nUTXVqvWVfwyf5VjFmY5Ykn3JP86SmBrG/tB3c/RTTf7QtvST8hWXRQBqi/te+8f8AAc09by0b/loB/vAiseigDeV43+66t9CDTq5/p04+lTJdXMfSQkej/MP1oA2qKoR6gpwJUK/7Scj8utXEkjkG5GDD2P8AMUgH0UUUAFFFJQAUUUUAFFFJQAtJRRQAUlFFABR2oo+lAB1pKKP60AFFFFACUHjNH/66KAEpaSj/APVQAc0/I9KZUufpQA5uppKVuppKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACimsyopZiAo5JNZlxePLlI8rH0J/ib60AWp72KLKph3/wDHR9TWdLNNMcuxPoOij6Co6KYBRRRQAUUUUAFFFFABRRRQAUUUUAFKruhDIxUjuDikooA0IL/os4/4Gv8AUVfBVgCpBB6Ecg1gVLBcSwH5eUP3lPQ/SgDaoqOKaOZdyH/eB6qfepKQBRRRQAlFFFABSUUUAFFFFABRRSf5NABxR6e1FJQAcUUUnP6UALSf5/GjvRz+FAB06d6KT6UGgA96kyf8mo//ANdP59P1oAlbqaSlbqaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACmu6RqzucKvJNKSACScADJJ7Csi6uDO2BkRqflHr7mgBLi5edu4QH5V/qagoopgFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFACUUUUAPjkkiYOhwR+RHoa14J0nTI4YffX0NYtPileJ1dDyOoPQj0NAG7SUyKVJkDr36juD6U+kAUhoooAKKKKACij/JpKACj/PNFFABScUelFACUdqP8mj+dABn9KMjij60d+tACf5FH5Uf59qOOlACfhUn40zmn4oAlbqaSlbqaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKhuJhDEz/xfdQerGgCpfXGT5CHgf6w+/8AdqhQSSSScknJPqTRTAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkoooAKKKKACiiigCe2nMEnP+rbhx6e9bHoQevT3zXP1p2M+9DE33k5X/AHf/AK1AF2koNFIAoopKAFpKKPSgApPX0pf8mkoAKKTPP1paAE+lFFIT/ntQAelHAoz0oz/hQAd6T155oooAKk2+wqLPt/8AWqTj1P5GgCZuppKVuppKACiiigAooooAKKKKACiiigAooooAKKKKACiiigArJvpd8uwH5Y+P+BHrWnK4jjkc/wAKkj69qwiSSSepJJ+ppgFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUUUAFFFFABRRSUAFFFFABT4pDFIkg/hPPuO4plFAG8CGAYchgCD7HmlqpYy74dp6xnH4HkVapALSUUUAH+NFFJQAc0f5+tHFJQAUUUepoAP/r0nP/1sUH1ozQAUnOaPwo9OlAAcd6T60tJQAHn+lSZPotR/55qTJ/yKAJm6mkpW6mkoAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAKWoPiNE/vtk/RazKt6g2Zgv9xB+Z5qpTAKKKKACiiigAooooAKKKKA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',
                    password: '',
                    gender: 'Male',

                    checkPasswordStrength() {
                        var strongRegex = new RegExp("^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#\$%\^&\*])(?=.{8,})");
                        var mediumRegex = new RegExp(
                            "^(((?=.*[a-z])(?=.*[A-Z]))|((?=.*[a-z])(?=.*[0-9]))|((?=.*[A-Z])(?=.*[0-9])))(?=.{6,})");

                        let value = this.password;

                        if (strongRegex.test(value)) {
                            this.passwordStrengthText = "Strong password";
                        } else if (mediumRegex.test(value)) {
                            this.passwordStrengthText = "Could be stronger";
                        } else {
                            this.passwordStrengthText = "Too weak";
                        }
                    }
                }
            }
        </script>
        @endpush --}}

    </div>
</div>
