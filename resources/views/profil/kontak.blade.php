<x-layouts.app>
    <div class="px-10">
        <div class="container mx-auto py-24">
            <div class="flex flex-wrap">
                <h2 class="w-full text-3xl md:text-4xl font-bold text-center">Hubungi Kami</h2>
            </div>
            <div class="flex flex-wrap contact-bg mt-10 items-end lg:px-10 pb-10 gap-1 lg:gap-8"
                style="background: url(http://localhost:8000/static/img/halaman1.jpg) no-repeat; background-size:cover; height: 600px;">
                <div class="lg:w-1/4 bg-slate-100/70 lg:bg-slate-100/70 lg:h-[240px] ">
                    <div class="border-b border-gray-300 lg:mb-4">
                        <h3 class="text-lg text-gray-900 p-5 font-bold pb-2">Alamat</h3>
                    </div>
                    <div class="text-gray-900 p-5">
                        <p class="leading-7 text-lg font-semibold">W3MQ+QHJ, Jl. Raya Malangbong - Ciawi, Sukamanah, Kec. Malangbong, Kabupaten Garut, Jawa Barat 44188</p>
                    </div>
                </div>
                <div class="lg:w-1/4 bg-slate-100/70 lg:bg-slate-100/70 lg:h-[240px] ">
                    <div class="border-b border-gray-300 lg:mb-4">
                        <h3 class="text-lg text-gray-900 p-5 font-bold pb-2">Phone</h3>
                    </div>
                    <div class="text-gray-900 p-5">
                        <p class="leading-7 text-lg font-semibold">(235) 854 5568 5586<br>
                            +91 5586 5585 6623</p>
                    </div>
                </div>
                <div class="lg:w-1/4 bg-slate-100/70 lg:bg-slate-100/70 lg:h-[240px] ">
                    <div class="border-b border-gray-300 lg:mb-4">
                        <h3 class="text-lg text-gray-900 p-5 font-bold pb-2">Email</h3>
                    </div>
                    <div class="text-gray-900 p-5">
                        <p class="leading-7 text-lg font-semibold">info@rsudmalangbong.com<br>rsud@malangbongloker.com<br>
                            rsud@lamangbong.com</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">

                <div>
                    <h3 class="text-2xl font-semibold lg:mb-4">Kirim Pesan</h3>
                    <form>
                        <div>
                            <input
                                class="appearance-none border w-full py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="username" type="text" placeholder="Name*">
                            <input
                                class="appearance-none border w-full py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="username" type="email" placeholder="Email*">
                            <input
                                class="appearance-none border w-full py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="username" type="number" placeholder="Phone*">
                            <textarea placeholder="Message"
                                class="h-32 w-full appearance-none border py-4 px-4 mb-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                            <button class="bg-green-600 hover:bg-green-700 duration-150 text-white text-sm font-bold py-4 px-8">
                                Kirim
                            </button>
                        </div>
                    </form>
                </div>

                <div class="overflow-x-hidden">
                    <div class="mapouter">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31676.212247377935!2d108.085248!3d-7.064780799999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f357c43521ee1%3A0x2a7d50321c3923fd!2sRSU%20Malangbong!5e0!3m2!1sid!2sid!4v1728028038472!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        {{-- <div class="gmap_canvas"><iframe width="100%" height="400" id="gmap_canvas"
                                src="https://maps.google.com/maps?q=university%20of%20san%20francisco&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe></div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//End Services -->
</x-layouts.app>
