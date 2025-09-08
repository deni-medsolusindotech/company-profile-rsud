@slot('icon') bx bx-chat @endslot
<div>
    

<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <div class="flex flex-wrap items-center justify-between px-10 pb-4 space-y-4 flex-column">
        <div class="relative " >
            <div class="absolute inset-y-0 left-0 flex items-center text-white pointer-events-none bg-slate-800 rounded-l-md rtl:inset-r-0 rtl:right-0 ps-3">
                <i class="p-1 bx bx-calendar-minus"></i>
            </div>
            <input wire:model.live="start_filter" type="date" id="table-search" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg ps-10 w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search for items">
        </div>
        <div class="relative " >
            <div class="absolute inset-y-0 left-0 flex items-center text-white pointer-events-none bg-slate-800 rounded-l-md rtl:inset-r-0 rtl:right-0 ps-3">
                <i class="p-1 bx bx-calendar-plus"></i>
            </div>
            <input wire:model.live="end_filter" type="date" id="table-search" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg ps-10 w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search for items">
        </div>
    </div>
    <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th scope="col" class="px-2 py-2">
                    No
                </th>
                <th scope="col" class="px-2 py-2">
                    Nama
                </th>
                <th scope="col" class="px-2 py-2">
                    Email
                </th>
                <th scope="col" class="px-2 py-2">
                    No Hp
                </th>
                <th scope="col" class="px-2 py-2">
                    Pesan
                </th>
                <th scope="col" class="px-2 py-2">
                    Tanggal
                </th>
            </tr>
        </thead>
        <tbody>
            @php
                $count = 0;
            @endphp
            @forelse ($skm as $index => $survey)
            @php
                $count += 1;
            @endphp
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <td class="w-4 p-2">
                    {{  $index + 1}}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->nama }}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->email }}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->nomor_hp}}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->pesan}}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->created_at->format('d F Y') }}
                </td>
                
            </tr>
            @empty

                <tr>
                    <td colspan="16" class="p-10 text-center">
                        Tidak Ada Data Survey Kepuasan
                    </td>
                </tr>

            @endforelse
            @if (count($skm))
            
            
            @endif

        </tbody>
    </table>
    <div class="p-10">

        {{ $skm->links() }}

    </div>
    <div class="flex justify-center p-10 text-center">
        <a href="/hasil-survey-kepuasan/export?start={{ $start }}&&end={{ $end }}" target="_blank" class="px-10 py-3 text-center text-white transition-all duration-500 bg-green-500 shadow-lg rounded-xl hover:scale-125">Export</a>
    </div>
</div>

</div>
