<!-- start footer -->
<div class="p-5 md:pb-5 md:pt-14 bg-colorSealBrown md:flex md:justify-between py-10 md:py-14 lg:py-20 px-10 md:px-20 lg:px-28 gap-14 text-[#FCFAEE]">
    <div class="grid grid-cols-1 md:flex md:justify-between mb-10 w-full">
        <div class="">
            <div class="mb-3 md:justify-start">
                <h4 class="text-3xl font-semibold font-poppins">AG Bata</h4>
            </div>
            <div class="grid font-poppins text-[#FCFAEE] gap-2 text-sm">
                <div class="flex gap-2 items-center">
                    <img class="w-5 h-5" src="{{ asset('image/wa.png') }}" alt="">
                    <a href="https://api.whatsapp.com/send?phone=+6285801898315&text=Halo UD AG Bata , Bisa meminta informasi lebih lanjut?"
                        target="blank" class="hover:text-colorWood transition delay-100 duration-300 ease-in-out">
                        085801898315</a>
                </div>
                <div class="flex gap-2 items-center">
                    <img class="w-5 h-5" src="{{ asset('image/instagram.png') }}" alt="">
                    <a href="https://www.instagram.com/ag.batatempel/" target="blank"
                        class="hover:text-colorWood transition delay-100 duration-300 ease-in-out">
                        @ag.batatempel</a>
                </div>
            </div>
        </div>
        <div class="mt-8 md:mt-0">
            <h3 class="font-semibold text-base font-poppins mb-3"><span class="border-b-2 border-[#FCFAEE]">Maps</span>
            </h3>
            <iframe class="w-full md:h-60 y-2"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1977.5331514791992!2d110.16992813967286!3d-7.567750699999993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a8ddb6981306d%3A0xc5494e9e52923ba1!2sAG%20Expo%20Bata%20Tempel!5e0!3m2!1sid!2sid!4v1730794766785!5m2!1sid!2sid"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        @php
            $rs_kategori = App\Models\bataag\Kategori::all();
        @endphp
        <div class="mt-8 md:mt-0  text-[16px] md:text-start md:flex md:justify-center">
            <div class="footer">
                <h3 class="font-semibold text-base font-poppins mb-3"><span class="border-b-2 border-[#FCFAEE]">Produk
                        Kami</span></h3>
                <div class="grid gap-y-2 font-normal">
                    <a href="{{ route('daftar-produk', ['slug' => 'semua-produk']) }}"
                        class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                            class="fa fa-chevron-right text-xs"></i> Semua Produk</a>
                    @foreach ($rs_kategori as $kategori)
                        <a href="{{ route('daftar-produk', ['slug' => $kategori->slug]) }}"
                            class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                                class="fa fa-chevron-right text-xs"></i>
                            {{ $kategori->kategori_name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mt-8 md:mt-0  text-[16px] md:text-start md:flex md:justify-center">
            <div class="footer">
                <h3 class="font-semibold text-base font-poppins mb-3"><span class="border-b-2 border-[#FCFAEE]">Quick
                        Link</span></h3>
                <div class="grid gap-y-2 font-normal">
                    <a href="{{ route('home') }}"
                        class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                            class="fa fa-chevron-right text-xs"></i>
                        Home</a>
                    <a href="{{ route('daftar-produk', ['slug' => 'semua-produk']) }}"
                        class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                            class="fa fa-chevron-right text-xs"></i>
                        Produk</a>
                    <a href="{{ route('cara-pesan') }}"
                        class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                            class="fa fa-chevron-right text-xs"></i>
                        Cara pesan</a>
                    <a href="{{ route('tentang-kami') }}"
                        class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                            class="fa fa-chevron-right text-xs"></i>
                        Tentang Kami</a>
                    <a href="{{ route('galery-produk') }}"
                        class="text-sm font-poppins hover:text-colorWood transition delay-100 duration-300 ease-in-out"><i
                            class="fa fa-chevron-right text-xs"></i>
                        Galery</a>
                    {{-- <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                        Blog</a> --}}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- start phone -->
<div class="phone">
    <a href="https://api.whatsapp.com/send?phone=+6285801898315&text=Halo UD AG Bata , Bisa meminta informasi lebih lanjut?"
        target="blank"
        class="hover:-translate-y-3 right-0 duration-300 transition ease-in-out delay-150 flex items-center gap-2 fixed cursor-pointer shadow-md z-[100] bottom-5 md:bottom-8 p-3 bg-[#24cd3d] hover:bg[#6BCC7AFF] font-poppins rounded-bl-2xl rounded-tl-2xl text-white text-sm">
        <img class="w-5 md:w-7" src="{{ asset('image/wa.png') }}" alt="">
        <p>Hubungi Kami</p>
    </a>
</div>
<!-- end phone -->
<!-- start phone -->
<div class="phone hidden" id="backToTopBtn">
    <div
        class="h-7 w-7 md:h-14 md:w-14 hover:-translate-y-3 duration-300 transition ease-in-out delay-150 flex  items-center fixed cursor-pointer shadow-md z-[100] bottom-20 md:bottom-24 right-2 md:right-10 bg-colorWood rounded-full text-white">
        <i class="mx-auto text-sm md:text-lg fa fa-arrow-up"></i>
    </div>
</div>
<!-- end phone -->
<style>
    .swiper-pagination-bullet {
        background-color: #043873;
        height: 10px;
        width: 10px;
    }
</style>

<!-- Slider main container -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
{{-- aos --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
<script>
    AOS.init();
</script>
@yield('javascript')
<script>
    $(document).ready(function() {
        // Fungsi untuk menampilkan atau menyembunyikan tombol saat scroll
        $(window).scroll(function() {
            if ($(this).scrollTop() > 40) {
                $('#backToTopBtn').fadeIn(); // Tampilkan tombol
            } else {
                $('#backToTopBtn').fadeOut(); // Sembunyikan tombol
            }
        });

        // Fungsi untuk menggulir kembali ke atas ketika tombol diklik
        $('#backToTopBtn').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 'slow'); // Smooth scroll ke atas
            return false;
        });
    });
</script>
<script>
    // Langkah 3: Inisialisasi CountUp
    var clientCount = new CountUp('clientCounter', 1000); // Menghitung sampai 1000
    if (!clientCount.error) {
        clientCount.start(); // Memulai hitungan
    } else {
        console.error(clientCount.error);
    }
</script>
<style>
    .navbar.active {
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        transition: .3s ease-in-out;
    }

    .h-bg {
        height: calc(100vh - 76px);
    }
</style>
<script>
    // $(document).scroll(() => {
    //     $('.navbar').toggleClass('fixed shadow-2xl duration-300 transition ease-in-out delay-150', $(
    //         this).scrollTop() > 150);
    // });

    const barMenu = document.getElementById('bar-menu');
    const mobileMenu = document.getElementById('menu-mobile');

    barMenu.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        mobileMenu.classList.toggle('flex');
    });

    var swiper = new Swiper(".mySwiperProduk", {
        navigation: {
            nextEl: ".prod-right",
            prevEl: ".prod-left",
        },
        autoplay: {
            delay: 3000,
        },
        // Responsive breakpoints
        breakpoints: {
            // when window width is >= 769px
            900: {
                slidesPerView: 4,
                spaceBetween: 20
            },
            769: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            415: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            400: {
                slidesPerView: 1,
                spaceBetween: 20
            },

        }
    });
    var swiper = new Swiper(".mySwiperTesti", {
        pagination: {
            el: ".swiper-pagination",
        },
        autoplay: {
            delay: 2000,
        },
    });
    var swiper = new Swiper(".mySwiperBackground", {
        navigation: {
            nextEl: ".bgrn-right",
            prevEl: ".bgrn-left",
        },
        fadeEffect: {
            crossFade: true
        },
        virtualTranslate: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: true,
        },
        loop: true,
        speed: 1000,
        slidersPerView: 1,
        effect: "fade"
    });
    var swiper = new Swiper(".detailProduk", {
        pagination: {
            el: ".swiper-pagination",
        },
        // Responsive breakpoints
        breakpoints: {
            // when window width is >= 769px
            900: {
                slidesPerView: 6,
                spaceBetween: 10
            },
            820: {
                slidesPerView: 5,
                spaceBetween: 10
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 10
            },
            415: {
                slidesPerView: 4,
                spaceBetween: 10
            },
            400: {
                slidesPerView: 4,
                spaceBetween: 10
            },
            375: {
                slidesPerView: 5,
                spaceBetween: 10
            },
            360: {
                slidesPerView: 5,
                spaceBetween: 10
            },
        }
    });    
</script>
</body>

</html>
