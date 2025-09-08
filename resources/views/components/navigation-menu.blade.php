
<ul class="p-3 overflow-y-auto bg-gray-800" @mouseover="isOpen = true" @mouseout="isOpen = false">
    <x-sidebar-link href="/dashboard" icon="bx bx-home" >Dashboard</x-sidebar-link>
        <x-sidebar-link href="/portal-berita" icon="bx bx-news">Portal Berita</x-sidebar-link>
        <x-sidebar-link href="/laporan-pengaduan" icon="bx bx-chat">Pengaduan</x-sidebar-link>
        <x-sidebar-link href="/set-up" icon="bx bx-cog">Set Up</x-sidebar-link>
        <hr class="mt-2"/>
        <x-sidebar-link href="/hasil-survey-kepuasan" icon="bx bx-detail">Hasil Survey Kepuasan </x-sidebar-link>
        <x-sidebar-link href="/laporan-skm" icon="bx bx-chat">Laporan SKM</x-sidebar-link>
        <hr class="mt-2"/>

    <x-sidebar-link href="/log-system" icon="bx bx-history">Log System</x-sidebar-link>
    <x-sidebar-link href="/room" icon="bx bx-cog">Set Up</x-sidebar-link>
    
</ul>