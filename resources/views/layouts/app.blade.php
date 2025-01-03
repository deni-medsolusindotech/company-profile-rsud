@php
    $pathArray = explode('/', request()->path());
    $link = '';
    set_time_limit(600); // Increases the limit to 600 seconds
@endphp

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" data-mode="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ isset($title) ? str($title)->title() :  str(request()->path())->replace('/',' ')->title() }}</title>
    @livewireStyles()
    @livewireScripts()
    @vite(['resources/js/app.js', 'resources/css/app.css', 'resources/js/main.js'])
    <link rel="icon" href="/assets/img/favicon-32x32.png" class="rounded-full" type="image/x-icon" />

    <link rel="stylesheet" href="/assets/css/icons.css">
    {{-- <script src="/js/jquery.min.js"></script> --}}
    <style>
        /* Hide scrollbar for Chrome, Safari and Opera */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .hide-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
        .w-minus-20 {
            width: calc(100% - 80px);
        }
        .h-minus-20 {
            min-height: calc(100% - 100px);
        }

    </style>

     <style>
        .transparent-text {
          color: transparent;
          background-clip: text;
          -webkit-background-clip: text;
        }
      </style>

    @stack('style')
    @stack('script')
    <script>
        function loading(){
            $('.main').addClass('animate__animated animate__fadeOut animmate__slower');
        }
    </script>
</head>
<body class="overflow-hidden font-sans antialiased bg-gray-100">
    <div x-data="{ isOpen: false }" class="relative flex w-screen h-screen ">
        <!-- Sidebar -->
        <aside :class="isOpen ? 'w-64' : 'w-20'" class="z-50 h-screen transition-all duration-500 bg-white shadow-md print:hidden lg:h-auto ">
            <div class="bg-gray-800">

                <div class="p-4 border-b border-gray-100" x-transition @mouseover="isOpen = true" @mouseout="isOpen = false">
                    <a href="#" class="flex items-center w-full text-gray-200 ms-1">
                        <img src="/assets/img/logo.png" alt="logo" class="object-cover w-10 h-10 rounded-full" x-show="!isOpen">
                        <div class="flex items-center justify-between w-full text-green-500 transition-all duration-700" x-show="isOpen">
                          <h1 class="text-sm font-bold"> RSUD <br> Malangbong</h1>
                          <img src="/assets/img/logo.png" class="transition-all duration-500 h-[40px] mx-auto" height="100" x-show="isOpen" alt="">
                        </div>
                    </a>
                </div>
                <div class="h-full overflow-y-auto hide-scrollbar " >
                    <x-navigation-menu/>
                </div>
            </div>
        </aside>
        <!-- Main content -->
        <div class="flex flex-col flex-1 shadow-2xl hover print:hidden">
            <!-- Top Nav -->
            <div class="z-30 flex items-center justify-between w-full p-4 bg-white shadow-md">
                @unlessrole ('najjo admin')
                    <div class="">
                        <a href="#" @click="isOpen = !isOpen" class="relative flex items-center text-gray-800 transition-all duration-500 transform group hover:scale-x-105 hover:font-extrabold ">
                            <div class="text-transparent w-96">
                                {{ auth()->user()->name }}
                            </div>
                            <h1 class="absolute w-full mt-6 font-serif text-xl font-bold left-14 h-14 text-pretty">  </h1>
                        </a>
                    </div>
                @endunlessrole
                {{-- <x-notification /> --}}
                <x-user-action/>
            </div>
        </div>
        <div class="absolute h-full pb-16 mt-16 overflow-auto ms-20 w-minus-20 hover:z-10 hide-scrollbar app">
            <!-- Breadcrumb and Main Content -->
            <div class="block w-full px-4 pt-4 bg-slate-600">
                <x-breadcumb :icon="$icon"/>
                {{-- <div class="bottom-0 w-full p-2 bg-white shadow-md main animate__animated animate__fadeIn animmate__slower rounded-b-md h-minus-20"> --}}
                <div class="bottom-0 w-full p-2 bg-white shadow-md main animate__animated animate__fadeIn animmate__slower animate__genieIn rounded-b-md h-minus-20">
                    {{ $slot }}
                </div>


                <footer class="bottom-0 py-2 mt-3 mb-0 text-gray-300 bg-gray-800 -mx-96">
                    <div class="container flex flex-col items-center justify-center mx-auto">
                        <p class="text-sm">&copy;  V.3 {{ date('Y') }} CRS by Najjo Hotels. All rights reserved.</p>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    @stack('script-bottom')
    <x-sweat-alert/>

</body>
</html>
