<table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
        <tr>
            <td align="center" style="padding-top: 10px; padding-bottom: 10 px; bg-color:green;" colspan="16"> <h1> <b> RSUD Malangbong  </b> <i>- Survey Kepuasan Masyarakat ( {{ $start }} - {{ $end  }} )  </i></h1> </td>
        </tr>
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" scope="col" class="px-2 py-2">
                No
            </th>
            <th align="center" width="20" scope="col" class="px-2 py-2">
                Pendidikan
            </th>
            <th align="center" width="20" scope="col" class="px-2 py-2">
                Pekerjaan
            </th>
            <th align="center" width="20" scope="col" class="px-2 py-2">
                Jenis Kelamin
            </th>
            <th align="center" width="20" scope="col" class="px-2 py-2">
                Umur
            </th>
            <th align="center" width="20" scope="col" class="px-2 py-2">
                Tanggal
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U1
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U2
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U3
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U4
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U5
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U6
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U7
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U8
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                U9
            </th>
            <th align="center" scope="col" class="px-2 py-2">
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
            <td align="center" class="w-4 p-2">
                {{  $index + 1}}
            </td>
            <td align="center" class="px-2 py-2">
                {{ $survey->pendidikan }}
            </td>
            <td align="center" class="px-2 py-2">
                {{ $survey->pekerjaan }}
            </td>
            <td align="center" class="px-2 py-2">
                {{ $survey->jenis_kelamin }}
            </td>
            <td align="center" class="px-2 py-2">
                {{ $survey->usia }}
            </td>
            <td align="center" class="px-2 py-2">
                {{ $survey->created_at->format('d F Y') }}
            </td>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u1}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u2}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u3}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u4}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u5}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u6}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u7}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u8}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->u9}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $survey->hasil}}
            </th>
        </tr>
        @empty

            <tr>
                <td align="center" colspan="16" class="p-10 text-center">
                    Tidak Ada Data Survey Kepuasan
                </td>
            </tr>

        @endforelse
        @if (count($skm))
            
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" class="text-center" colspan="6">
                <div class="w-full text-center">
                    Jumlah Nilai/Unsur
                </div>
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u1}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u2}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u3}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u4}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u5}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u6}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u7}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u8}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u9}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
               
            </th>
        </tr>
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" class="text-center" colspan="6">
                <div class="w-full text-center">
                    Banyak Data
                </div>
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{  $count }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
               
            </th>
        </tr>
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" class="text-center" colspan="6">
                <div class="w-full text-center">
                    NRR
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u1 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u2 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u3 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u4 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u5 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u6 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u7 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u8 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ $u9 / $count}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
               
            </th>
        </tr>
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" class="text-center" colspan="6">
                <div class="w-full text-center">
                    NRR Tertimbang
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u1 / $count) / 9,2)}}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u2 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u3 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u4 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u5 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u6 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u7 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u8 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
                {{ round(($u9 / $count) / 9,2) }}
            </th>
            <th align="center" scope="col" class="px-2 py-2">
               
            </th>
        </tr>
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" class="text-center" colspan="6">
                <div class="w-full text-center">
                    Jumlah NRR IKM Tertimbang
            </th>
            <th align="center" scope="col" class="px-2 py-2 text-center" colspan="9">
               {{  round((($u1 +$u2 +$u3 +$u4 +$u5 +$u6 +$u7 +$u8 +$u9) / 9) / $count, 2);  }}
            </th>
        </tr>
        <tr  class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
            <th align="center" class="text-center" colspan="6">
                <div class="w-full text-center">
                   Nilai IKM  ( Jumlah NRR IKM Tertimbang *25)
            </th>
            <th align="center" scope="col" class="px-2 py-2 text-center" colspan="9">
               {{  round((($u1 +$u2 +$u3 +$u4 +$u5 +$u6 +$u7 +$u8 +$u9) / 9) / $count * 25, 2);  }}
            </th>
        </tr>
        @endif

    </tbody>
</table>

