<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>RSUD Malangbong</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" sizes="32x32">
    <link rel="stylesheet" type="text/css" href="/static/css/style.css" />
    <link rel="stylesheet" type="text/css" href="/static/aos-master/demo/css/styles.css" />
    @vite('resources/js/main.js')
    @vite('resources/js/app.js')
    @vite('resources/css/app.css')

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        .container {
            max-width: 1280px;
        }
    </style>
    <script type="text/javascript" src="/static/js/alpine.js"></script>


</head>

<body class="relative" x-data="{ isLoading: @if (session()->get('loading') == 1) true @else false @endif }" x-init="window.onload = () => setTimeout(() => isLoading = false, 5000)">
    @php
    if (session()->get('loading') != null && session()->get('loading') > 1) {
        $s = session()->get('loading') - 1;
        session()->put('loading', $s);
    } else {
        session()->put('loading', 2);
    }
@endphp
    <div x-show="isLoading" x-cloak
        class="absolute relative z-50 w-full min-h-screen bg-green-400">
        <div class="flex items-center justify-center min-h-screen bg-green-400"">
            <div class="flex justify-center lg:w-2/3 sm:w-4/3" @click="isLoading = false">
                <div class="rounded-full shadow-2xl bg-green-50 md:hidden p-5 w-[50%] animate__animated animate__fadeInLeft">
                    <img src="/assets/img/logo.png"
                    class="md:w-full md:hidden shadow-yellow-900" alt="">
                </div>
                <div class="mt-10 ms-3 animate__animated animate__fadeInDown md:hidden">
                    <h1 class="p-0 -mb-6 text-xl font-bold text-white">RSUD</h1> <br>
                    <h1 class="text-xl font-bold text-white ">MALANGBONG</h1>
                </div>
                <img src="/assets/img/loading (3).gif" class="hidden shadow-2xl md:w-full md:flex shadow-yellow-900"
                alt="">
            </div>
        </div>
        <div class="lg:hidden animate-spin absolute bottom-20 left-[45%] w-[50px] p-2 bg-gradient-to-tr from-green-500 via-yellow-400 to-green-700 h-[50px] rounded-full">
            <div class="w-full h-full bg-green-400 rounded-full">

            </div>
        </div>
    </div>
    <div x-show="!isLoading" x-cloak>
        <header class="sticky top-0 z-50 w-full bg-white ">
            <!-- Top Section -->
            <div class="container hidden pl-10 mx-auto lg:block xl:pl-0">
                <div class="flex items-center self-center w-48 py-1 lg:ml-0 lg:w-auto">
                    <a href="#" class="animate__animated animate__fadeInDown">
                        <img src="/static/img/logo.png" class="hidden md:flex animate__animated animate__fadeInDown"
                            width="60" height="38" alt="logo">
                    </a>
                    <div class="ms-3 animate__animated animate__fadeInDown">
                        <h1 class="p-0 -mb-6 text-sm font-bold text-green-600">RSUD</h1> <br>
                        <h1 class="text-sm font-bold text-green-600 ">MALANGBONG</h1>
                    </div>
                    <div class="ml-auto -me-20 animate__animated animate__fadeInRight">
                        <div class="inline-block px-10 py-3 mr-8 border-l border-grey-100">

                            <div class="inline-block me-4">
                                <img src="/static/img/kemenkes.png" class="h-[40px]" alt="">
                            </div>
                            <div class="inline-block me-4">
                                <img src="/static/img/berahlak.png" class="h-[40px]" alt="">
                            </div>
                            <div class="inline-block me-4">
                                <img src="/static/img/kabupaten.png" class="h-[40px]" alt="">
                            </div>
                            <div class="inline-block me-4">
                                <img src="/static/img/unggul.jpg" class="h-[40px]" alt="">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!--//End Top Section -->
            <!-- Navbar -->
            <x-layouts.navbar />
            <!--//End Navbar -->
        </header>
        {{-- header --}}
        <x-layouts.header />
        {{-- end header --}}
        <!--====================== Main ======================-->
        <main>
            {{ $slot }}
        </main>
        <!--====================== End Main ======================-->
        <!--====================== Footer ======================-->
        <x-layouts.footer />
        <!--//End Footer -->

    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    @stack('script')
    <script>
        AOS.init();
    </script>
</body>

</html>
