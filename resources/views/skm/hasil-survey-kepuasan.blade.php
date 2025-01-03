@slot('icon') bx bx-detail @endslot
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
                    Pendidikan
                </th>
                <th scope="col" class="px-2 py-2">
                    Pekerjaan
                </th>
                <th scope="col" class="px-2 py-2">
                    Jenis Kelamin
                </th>
                <th scope="col" class="px-2 py-2">
                    Umur
                </th>
                <th scope="col" class="px-2 py-2">
                    Tanggal
                </th>
                <th scope="col" class="px-2 py-2">
                    U1
                </th>
                <th scope="col" class="px-2 py-2">
                    U2
                </th>
                <th scope="col" class="px-2 py-2">
                    U3
                </th>
                <th scope="col" class="px-2 py-2">
                    U4
                </th>
                <th scope="col" class="px-2 py-2">
                    U5
                </th>
                <th scope="col" class="px-2 py-2">
                    U6
                </th>
                <th scope="col" class="px-2 py-2">
                    U7
                </th>
                <th scope="col" class="px-2 py-2">
                    U8
                </th>
                <th scope="col" class="px-2 py-2">
                    U9
                </th>
                <th scope="col" class="px-2 py-2">
                    Nilai <br> Kepuasan
                </th>
            </tr>
        </thead>
        <tbody>
            @php
                $u1 = 0 ;$u2 = 0 ;$u3 = 0 ;$u4 = 0 ;$u5 = 0 ;$u6 = 0 ;$u7 = 0 ;$u8 = 0 ;$u9 = 0;
                $count = 0;
            @endphp
            @forelse ($skm as $index => $survey)
            @php
                $count += 1;
                $u1 += $survey->u1 ;$u2 += $survey->u2 ;$u3 += $survey->u3 ;$u4 += $survey->u4 ;$u5 += $survey->u5 ;$u6 += $survey->u6 ;$u7 += $survey->u7 ;$u8 += $survey->u8 ;$u9 += $survey->u9;
            @endphp
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <td class="w-4 p-2">
                    {{  $index + 1}}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->pendidikan }}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->pekerjaan }}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->jenis_kelamin }}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->usia }}
                </td>
                <td class="px-2 py-2">
                    {{ $survey->created_at->format('d F Y') }}
                </td>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u1}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u2}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u3}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u4}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u5}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u6}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u7}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u8}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->u9}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $survey->hasil}}
                </th>
            </tr>
            @empty

                <tr>
                    <td colspan="16" class="p-10 text-center">
                        Tidak Ada Data Survey Kepuasan
                    </td>
                </tr>

            @endforelse
            @if (count($skm))
                
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th class="text-center" colspan="6">
                    <div class="w-full text-center">
                        Jumlah Nilai/Unsur
                    </div>
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u1}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u2}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u3}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u4}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u5}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u6}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u7}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u8}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u9}}
                </th>
                <th scope="col" class="px-2 py-2">
                   
                </th>
            </tr>
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th class="text-center" colspan="6">
                    <div class="w-full text-center">
                        Banyak Data
                    </div>
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{  $count }}
                </th>
                <th scope="col" class="px-2 py-2">
                   
                </th>
            </tr>
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th class="text-center" colspan="6">
                    <div class="w-full text-center">
                        NRR
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u1 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u2 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u3 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u4 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u5 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u6 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u7 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u8 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ $u9 / $count}}
                </th>
                <th scope="col" class="px-2 py-2">
                   
                </th>
            </tr>
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th class="text-center" colspan="6">
                    <div class="w-full text-center">
                        NRR Tertimbang
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u1 / $count) / 9,2)}}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u2 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u3 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u4 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u5 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u6 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u7 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u8 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                    {{ round(($u9 / $count) / 9,2) }}
                </th>
                <th scope="col" class="px-2 py-2">
                   
                </th>
            </tr>
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th class="text-center" colspan="6">
                    <div class="w-full text-center">
                        Jumlah NRR IKM Tertimbang
                </th>
                <th scope="col" class="px-2 py-2 text-center" colspan="9">
                   {{  round((($u1 +$u2 +$u3 +$u4 +$u5 +$u6 +$u7 +$u8 +$u9) / 9) / $count, 2);  }}
                </th>
            </tr>
            <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th class="text-center" colspan="6">
                    <div class="w-full text-center">
                       Nilai IKM  ( Jumlah NRR IKM Tertimbang *25)
                </th>
                <th scope="col" class="px-2 py-2 text-center" colspan="9">
                   {{  round((($u1 +$u2 +$u3 +$u4 +$u5 +$u6 +$u7 +$u8 +$u9) / 9) / $count * 25, 2);  }}
                </th>
            </tr>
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
