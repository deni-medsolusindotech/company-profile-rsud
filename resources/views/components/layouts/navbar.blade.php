<div class="container mx-auto animate__animated animate__fadeInUp">
    <nav x-data="{ isOpen: false }" @keydown.escape="isOpen = false"
        class="flex flex-wrap items-center justify-between px-10 py-2 shadow-xl lg:bg-green-600 lg:py-0">
        <div class="grid w-full grid-cols-1 gap-8 lg:hidden">
            <div>
                <a href="/" class="float-left">
                    <img src="/static/img/logo.png" loading="lazy" alt="logo" class="float-left w-[50px] h-[45px]">
                </a>
                <div class=" float-start animate__animated animate__fadeInDown ms-2">
                    <h1 class="p-0 -mb-6 text-sm font-bold text-green-600">RSUD</h1> <br>
                    <h1 class="-mb-10 text-sm font-bold text-green-600">MALANGBONG</h1>
                </div>
                <div class="float-right ">
                    <button @click="isOpen = !isOpen"
                        class="flex items-center float-right px-3 py-2 mt-1 text-teal-200 border border-teal-400 rounded lg:hover:text-white lg:hover:border-white focus:outline-none">
                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <title>Menu</title>
                            <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="flex-grow block w-full min-h-screen mt-3 text-center border-t-2 lg:flex lg:items-center lg:w-auto shadow-3xl lg:min-h-10 lg:border-none lg:mt-0"
            :class="{ 'block shadow-3xl': isOpen, 'hidden': !isOpen }" @click.away="isOpen = false"
            x-show.transition="true">
            <ul class="items-center justify-around flex-1 py-1 pt-6 pb-0 lg:pt-0 list-reset lg:flex">
                <!--   -->
                <li
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white">
                    <a @click="isOpen = false"
                        class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="/">HOME</a>
                </li>
                <li
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white">
                    <a @click="isOpen = false"
                        class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="/profil">PROFILE</a>
                </li>
                <!--Hoverable Link-->
                <li x-data="{ isdropdownOpen: false }" class="static pb-1 text-left hover:text-white lg:pb-0">
                    <a @click="isdropdownOpen = !isdropdownOpen" href="#"
                        class="relative inline-block w-full py-3 text-xs font-semibold text-green-700 border-b lg:py-5 lg:py-0 lg:border-none lg:w-auto lg:text-white lg:text-center"> STANDAR PELAYANAN
                        <div class="float-right">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </a>
                    <div class="left-0 z-10 w-full mt-1 text-left bg-green-500 shadow-xl mega-menu lg:mt-0 lg:mb-16 sm:mb-0 lg:absolute"
                        :class="{ 'block shadow-3xl': isdropdownOpen, 'hidden': !isdropdownOpen }"
                        @click.away="isdropdownOpen = false" x-show.transition="true">
                        <div class="container flex flex-wrap justify-between mx-2 mx-auto">
                            <div class="w-full mb-8 text-white">
                                <h2 class="px-4 py-8 text-2xl font-bold border-b border-opacity-25 border-indigo-light">
                                    Standar Pelayanan</h2>
                            </div>

                            <ul class="w-full px-4 sm:w-1/2 lg:w-1/4 lg:py-6 lg:pt-3">
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110 hover:text-center">
                                    <a href="/pelayanan-rawat-jalan" class="text-white">Rawat Jalan</a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-gawat-darurat" class="text-white">
                                        Gawat Darurat</a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-radiologi" class="text-white">
                                        Radiologi</a>
                                </li>
                            </ul>
                            <ul class="w-full px-4 sm:w-1/2 lg:w-1/4 lg:py-6 lg:pt-3">
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-rawat-inap" class="text-white"> Rawat Inap</a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-rawat-intensif" class="text-white"> Rawat Intensif </a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-farmasi" class="text-white"> Farmasi </a>
                                </li>

                            </ul>
                            <ul class="w-full px-4 sm:w-1/2 lg:w-1/4 lg:py-6 lg:pt-3">
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-bedah-sentral" class="text-white">Bedah Sentral </a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-laboratorium" class="text-white">Laboratorium</a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-rujukan" class="text-white">Rujukan</a>
                                </li>

                            </ul>
                            <ul class="w-full px-4 border-gray-600 sm:w-1/2 lg:w-1/4 lg:py-6 lg:pt-3">
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-ambulance" class="text-white">Ambulance</a>
                                </li>
                                <li class="flex items-center pb-4 transition-all duration-700 hover:scale-110">
                                    <a href="/pelayanan-administrasi-pembayaran" class="text-white">Administrasi Pembayaran</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!--end Hoverable Link-->
                <li x-data="{ isdropdownOpen: false }"
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white dropdown">
                    <a @click="isdropdownOpen = !isdropdownOpen"
                        class="inline-block w-full text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="#">INFO
                        <div class="float-right">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </a>
                    <ul class="z-10 mt-1 text-gray-700 dropdown-menu lg:mt-0 lg:absolute md:w-72"
                        :class="{ 'block shadow-3xl': isdropdownOpen, 'hidden': !isdropdownOpen }"
                        @click.away="isdropdownOpen = false" x-show.transition="true">
                        <li class=""><a
                                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                                href="/tarif-pelayanan">Tarif Pelayanan</a></li>
                        <li class=""><a
                                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                                href="/informasi-tempat-tidur">Informasi Tempat Tidur</a></li>
                        <li class=""><a
                                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                                href="/portal-berita">Berita</a></li>
                        <li class=""><a
                                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                                href="/galleri">Gallery</a></li>
                        <li class=""><a
                                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                                href="/struktur-organisasi">Struktur Organisasi</a></li>
                        <li class=""><a
                                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                                href="/skm">Survey Kepuasan Masyarakat</a></li>
                    </ul>
                </li>
                {{-- <li x-data="{ isdropdownOpen: false }"
          class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white dropdown">
          <a @click="isdropdownOpen = !isdropdownOpen"
            class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
            href="#">BLOG
            <div class="float-right">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd" />
              </svg>
            </div>
          </a>
          <ul class="z-10 w-56 mt-1 text-gray-700 dropdown-menu lg:mt-0 lg:absolute"
            :class="{ 'block shadow-3xl': isdropdownOpen, 'hidden': !isdropdownOpen }"
            @click.away="isdropdownOpen = false" x-show.transition="true">
            <li><a
                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/blog-grid">Grid</a></li>
                <li><a
                  class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                  href="/blog-masonry">Masonry</a></li>
            <li><a
                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/blog-fullwidth">Full Width</a></li>
            <li><a
                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/blog-grid-left-sidebar">left Sidebar</a></li>
            <li><a class="block px-4 py-4 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/blog-grid-right-sidebar">Right Sidebar</a></li>
          </ul>
        </li> --}}
                {{-- <li x-data="{ isdropdownOpen: false }"
          class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 dropdown hoverable lg:hover:text-white">
          <a @click="isdropdownOpen = !isdropdownOpen"
            class="inline-flex inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
            href="#">PAGES
            <div class="float-right">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd" />
              </svg>
            </div>
          </a>
          <ul class="z-10 w-56 mt-1 text-gray-700 dropdown-menu lg:mt-0 lg:absolute"
            :class="{ 'block shadow-3xl': isdropdownOpen, 'hidden': !isdropdownOpen }"
            @click.away="isdropdownOpen = false" x-show.transition="true">
            <li><a
                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/career">Career</a></li>
            <li><a
                class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/testimonial">Testimonial</a></li>
            <li><a class="block px-4 leading-10 text-white whitespace-no-wrap transition-all duration-500 bg-green-500 hover:scale-110"
                href="/404">404 page</a></li>
          </ul>
        </li>
        --}}

                <li
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white">
                    <a @click="isOpen = false"
                        class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="/dokter&jadwal">DOKTER & JADWAL</a>
                </li>
                <li
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white">
                    <a @click="isOpen = false"
                        class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="/pendaftaran-online">PENDAFTARAN ONLINE</a>
                </li>
                <li
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white">
                    <a @click="isOpen = false"
                        class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="/pengaduan">PENGADUAN</a>
                </li>
                <li
                    class="w-full py-3 pb-2 text-left text-green-700 border-b nav__item lg:py-0 lg:border-none lg:w-auto lg:text-white lg:pb-0 hoverable lg:hover:text-white">
                    <a @click="isOpen = false"
                        class="inline-block text-xs font-semibold no-underline lg:py-5 text-ml text-grey-900 hover:text-primary-500 hover:text-underline"
                        href="/kontak">CONTACT US</a>
                </li>
            </ul>
        </div>
    </nav>
</div>
