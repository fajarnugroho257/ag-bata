<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>--</title>
    {{-- @vite('resources/css/app.css') --}}
    {{-- <link href="{{ asset('dist/css/build.css') }}" rel="stylesheet"> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#000000" />
    <!-- Link Swiper's CSS -->
    <!-- <link rel="stylesheet" href="../assets/css/swiper-bundle.min.css" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    {{-- aous --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body class="relative">
    <nav
        class="md:px-[175px] md:py-6 md:flex md:justify-between md:items-center text-[#FCFAEE] bg-colorSealBrown py-5 px-4 absolute z-50 w-full header md:fixed">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                {{-- <img class="self-center mr-2" width="40" height="40" src="../assets/img/Logo.png" alt=""> --}}
                <h4 class="text-xl font-semibold font-poppins">AG Bata</h4>
            </div>
            <div class="md:hidden">
                <i class="fa fa-bars text-xl self-center cursor-pointer" id="bar-menu"></i>
            </div>
        </div>
        <div class="md:flex md:items-center gap-5 hidden" id="menu-list">
            <div class="md:flex md:items-center">
                <ul class="md:flex md:gap-5" id="list-data-menu">
                    <li class="py-2 dropdown-menu relative group">
                        <span class="flex items-center cursor-pointer font-poppins text-lg">Products <img
                                class="ml-3 self-center cursor-pointer" src="../assets/img/down.png"
                                alt=""></span>
                        <ul
                            class="bg-colorSealBrown text-[#FCFAEE] transition delay-150 duration-300 ease-in-out rounded-md my-2 shadow-md hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Web Aplication</a></li>
                            <li
                                class="md:relative px-4 py-2 hover:bg-slate-400 flex items-center justify-between cursor-pointer">
                                <p>Sub-menu</p>
                                <i class="fa fa-arrow-right self-center text-[12px]"></i>
                            </li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">SEO</a></li>
                        </ul>
                    </li>
                    {{-- <li class="py-2 dropdown-menu relative group">
                        <span class="flex items-center cursor-pointer">Solution <img
                                class="ml-3 self-center cursor-pointer" src="../assets/img/down.png"
                                alt=""></span>
                        <ul
                            class="bg-[#FAF7F0]  rounded-md my-2 shadow-md hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Web Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Mobile Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">SEO</a></li>
                        </ul>
                    </li>
                    <li class="py-2 dropdown-menu relative group">
                        <span class="flex items-center cursor-pointer">Resources <img
                                class="ml-3 self-center cursor-pointer" src="../assets/img/down.png"
                                alt=""></span>
                        <ul
                            class="bg-[#FAF7F0]  rounded-md my-2 shadow-md hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Web Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Mobile Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">SEO</a></li>
                        </ul>
                    </li>
                    <li class="py-2 dropdown-menu relative group">
                        <span class="flex items-center cursor-pointer">Pricing <img
                                class="ml-3 self-center cursor-pointer" src="../assets/img/down.png"
                                alt=""></span>
                        <ul
                            class="bg-[#FAF7F0]  rounded-md my-2 shadow-md hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Web Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Mobile Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">SEO</a></li>
                        </ul>
                    </li>
                    <li class="py-2 dropdown-menu relative group">
                        <span class="flex items-center cursor-pointer">Solution <img
                                class="ml-3 self-center cursor-pointer" src="../assets/img/down.png"
                                alt=""></span>
                        <ul
                            class="bg-[#FAF7F0]  font-poppins rounded-md my-2 shadow-md hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                            <li class="px-4 py-2 hover:bg-slate-400 text-xl"><a href="javascript:;">Web Aplication</a>
                            </li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">Mobile Aplication</a></li>
                            <li class="px-4 py-2 hover:bg-slate-400"><a href="javascript:;">SEO</a></li>
                        </ul>
                    </li> --}}
                </ul>
            </div>
        </div>
    </nav>
    <!-- hero section -->
    <div class="relative overflow-hidden h-screen ">
        <img src="{{ asset('image/bg-2.jpg') }}" class="w-full h-full" alt="">
    </div>
    <!-- end hero section -->
    {{-- start about --}}
    <div class="bg-white py-10 px-10 md:px-[175px]">
        <div data-aos="fade-up" data-aos-duration="1000">
            <div class="flex items-center">
                <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
                <h4
                    class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
                    Tentang <span class="border-b-2 md:border-b-4 border-colorZinnwal">Kami</span> </h4>
            </div>
            <div class="md:flex gap-5 mt-10">
                <div class="text-justify text-md md:w-[60%]">
                    <p class="font-Instrument mt-5 md:w-[90%]">
                        Selamat datang di UD SSJ, tempat Anda menemukan solusi terbaik untuk
                        kebutuhan
                        bahan
                        bangunan berkualitas
                        tinggi. Kami dengan bangga mempersembahkan berbagai produk bata unggulan yang menghadirkan
                        keindahan,
                        kekuatan, dan keandalan dalam desain arsitektur. <br> <br>
                        Sebagai perusahaan yang berkomitmen terhadap kualitas, UD SSJ telah lama menjadi pemimpin
                        industri
                        bahan
                        bangunan. Dengan pengalaman kami yang luas dan keahlian dalam pembuatan bata, kami telah
                        membangun
                        reputasi yang solid sebagai pilihan utama bagi para profesional dan pengembang properti.
                    </p>
                </div>
                <div class="w-full mt-5 md:w-[40%] shadow-2xl">
                    <img src="{{ asset('image/bg-2.jpg') }}" class="w-full h-80 rounded-lg shadow-md" alt="">
                </div>
            </div>
        </div>

    </div>
    {{-- end about --}}
    {{-- start kenapa --}}
    <div class="bg-slate-100 py-20 px-10 md:px-[175px]">
        <div data-aos="fade-right" data-aos-duration="1000">
            <div class="flex items-center">
                <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
                <h4
                    class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
                    Kenapa Harus <span class="border-b-2 md:border-b-4 border-colorZinnwal">Kami</span> ?
                </h4>
            </div>
            <div class="grid gap-y-5 grid-cols-1 md:flex md:justify-between mt-14">
                <div
                    class="bg-white border-2 border-colorZinnwal py-5 px-5 w-80 mx-auto md:mx-0 rounded-md hover:-translate-y-3 duration-300 transition ease-in-out delay-150">
                    <div class="img flex justify-center py-5 w-full h-32">
                        <img class="w-24 md:w-28" src="{{ asset('image/check.png') }}" alt="">
                    </div>
                    <h3 class="font-Instrument text-md mb-2 font-semibold text-colorZinnwal text-center">BARANG
                        BERKUALITAS
                    </h3>
                    <p class="text-colorZinnwal font-Instrument text-sm text-justify">Produk yang kami jual selalu
                        memiliki
                        mutu dan
                        kualitas yang sangat
                        baik.
                        Kami selalu berkomitmen
                        untuk memberikan yang terbaik untuk konsumen kami</p>
                </div>
                <div
                    class="bg-white border-2 border-colorZinnwal py-5 px-5 w-80 mx-auto md:mx-0 rounded-md hover:-translate-y-3 duration-300 transition ease-in-out delay-150">
                    <div class="img flex justify-center py-5 w-full h-32">
                        <img class="w-24 md:w-28" src="{{ asset('image/truck-2.png') }}" alt="">
                    </div>
                    <h3 class="font-poppins text-md mb-2 font-semibold text-colorZinnwal text-center">PENGIRIMAN CEPAT
                    </h3>
                    <p class="text-colorZinnwal font-Instrument text-sm text-justify">Produk yang kami jual selalu
                        memiliki
                        mutu dan
                        kualitas yang sangat
                        baik.
                        Kami selalu berkomitmen
                        untuk memberikan yang terbaik untuk konsumen kami</p>
                </div>
                <div
                    class="bg-white border-2 border-colorZinnwal py-5 px-5 w-80 mx-auto md:mx-0 rounded-md hover:-translate-y-3 duration-300 transition ease-in-out delay-150">
                    <div class="img flex justify-center py-5 w-full h-32">
                        <img class="w-24 md:w-28" src="{{ asset('image/deal.png') }}" alt="">
                    </div>
                    <h3 class="font-poppins text-md mb-2 font-semibold text-colorZinnwal text-center">TERPERCAYA</h3>
                    <p class="text-colorZinnwal font-Instrument text-sm text-justify">Produk yang kami jual selalu
                        memiliki
                        mutu dan
                        kualitas yang sangat
                        baik.
                        Kami selalu berkomitmen
                        untuk memberikan yang terbaik untuk konsumen kami</p>
                </div>
            </div>
        </div>
    </div>
    {{-- end kenapa --}}
    {{-- start produk --}}
    <div class="bg-white py-20 px-10 md:px-[175px]">
        <div data-aos="fade-left" data-aos-duration="1000">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
                    <h4 class="font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
                        Produk <span class="border-b-2 md:border-b-4 border-colorZinnwal">Kami</span>
                    </h4>
                </div>
                <div class="flex gap-3">
                    <button
                        class="prod-left bg-colorSealBrown h-8 w-8 md:h-12 md:w-12 rounded-full hover:bg-colorWood transition delay-50 duration-300 ease-in-out text-[#FCFAEE]"><i
                            class="fa fa-arrow-left"></i></button>
                    <button
                        class="prod-right bg-colorSealBrown h-8 w-8 md:h-12 md:w-12 rounded-full hover:bg-colorWood transition delay-50 duration-300 ease-in-out text-[#FCFAEE]"><i
                            class="fa fa-arrow-right"></i></button>
                </div>
            </div>
            <div class="flex md:justify-between mt-14">
                <div class="swiper mySwiperProduk">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-56">
                                <img class="w-full" src="{{ asset('image/produk2.jpg') }}" alt="">
                            </div>
                            <div class="p-3 pb-7">
                                <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">Bata Teracota
                                </h4>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-base">Rating</p>
                                    <div class="flex gap-2">
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-base">Harga</p>
                                    <p class="font-poppins text-base font-semibold">Rp 2.500</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-base">Ukuran</p>
                                    <p class="font-poppins text-base font-semibold">50 X 50</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['id' => 1]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-56">
                                <img class="w-full" src="{{ asset('image/produk3.jpg') }}" alt="">
                            </div>
                            <div class="p-3 pb-7">
                                <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">Bata Teracota
                                </h4>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-base">Rating</p>
                                    <div class="flex gap-2">
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-base">Harga</p>
                                    <p class="font-poppins text-base font-semibold">Rp 2.500</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-base">Ukuran</p>
                                    <p class="font-poppins text-base font-semibold">50 X 50</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['id' => 1]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-56">
                                <img class="w-full" src="{{ asset('image/produk1.jpg') }}" alt="">
                            </div>
                            <div class="p-3 pb-7">
                                <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">Bata Teracota
                                </h4>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-base">Rating</p>
                                    <div class="flex gap-2">
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-base">Harga</p>
                                    <p class="font-poppins text-base font-semibold">Rp 2.500</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-base">Ukuran</p>
                                    <p class="font-poppins text-base font-semibold">50 X 50</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['id' => 1]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-56">
                                <img class="w-full" src="{{ asset('image/produk1.jpg') }}" alt="">
                            </div>
                            <div class="p-3 pb-7">
                                <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">Bata Teracota
                                </h4>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-base">Rating</p>
                                    <div class="flex gap-2">
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-base">Harga</p>
                                    <p class="font-poppins text-base font-semibold">Rp 2.500</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-base">Ukuran</p>
                                    <p class="font-poppins text-base font-semibold">50 X 50</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['id' => 1]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-56">
                                <img class="w-full" src="{{ asset('image/produk4.jpg') }}" alt="">
                            </div>
                            <div class="p-3 pb-7">
                                <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">Bata Teracota
                                </h4>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-base">Rating</p>
                                    <div class="flex gap-2">
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-base">Harga</p>
                                    <p class="font-poppins text-base font-semibold">Rp 2.500</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-base">Ukuran</p>
                                    <p class="font-poppins text-base font-semibold">50 X 50</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['id' => 1]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-56">
                                <img class="w-full" src="{{ asset('image/produk1.jpg') }}" alt="">
                            </div>
                            <div class="p-3 pb-7">
                                <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">Bata Teracota
                                </h4>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-base">Rating</p>
                                    <div class="flex gap-2">
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                        <i class="fa fa-star text-yellow-300"></i>
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-base">Harga</p>
                                    <p class="font-poppins text-base font-semibold">Rp 2.500</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-base">Ukuran</p>
                                    <p class="font-poppins text-base font-semibold">50 X 50</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['id' => 1]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end produk --}}
    {{-- start testimoni --}}
    <div class="bg-slate-100 px-10 py-20 md:px-[175px]">
        <div data-aos="fade-right" data-aos-duration="1000">
            <div class="flex items-center">
                <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
                <h4
                    class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
                    Testimoni
                </h4>
            </div>
            <div class="grid gap-x-16 grid-cols-1 md:flex md:justify-between mt-8 md:mt-14">
                <div class="w-full md:w-[40%] mb-5 md:mb-0">
                    <h4 class="mb-5 text-colorZinnwal font-poppins text-lg font-bold">Apa yang mereka katakan tentang
                        kami
                        ?
                    </h4>
                    <p class="font-Instrument text-colorZinnwal font-thin">Kebanyakan dari mereka membeli feedback
                        positif
                        untuk kami
                        yang tidak lain
                        adalah kualitas produk terbaik
                        yang kami berikan</p>
                </div>
                <div class="w-full md:w-[60%]">
                    <div
                        class=" bg-white shadow-lg rounded-tr-[50px] rounded-bl-[50px] rounded-tl-lg rounded-br-lg py-7 ">
                        <div class="swiper mySwiperTesti">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="flex items-center">
                                        <div class="text-center w-[35%] text-colorZinnwal">
                                            <div class="w-10 h-10 md:w-20 md:h-20 mx-auto">
                                                <img class="w-full h-full rounded-full"
                                                    src="{{ asset('image/produk1.jpg') }}" alt="">
                                            </div>
                                            <h4 class="text-sm font-Instrument font-semibold mt-3">Antonio</h4>
                                            <p class="text-xs font-Instrument font-normal">Kab. Magelang</p>
                                        </div>
                                        <div class="w-[65%]">
                                            <div class="pr-7">
                                                <i class="fa fa-quote-left text-colorZinnwal"></i>
                                                <p class="text-xs md:text-base font-Instrument text-colorZinnwal">Lorem
                                                    ipsum dolor
                                                    sit
                                                    amet consectetur
                                                    adipisicing elit.
                                                    Dicta fugiat aliquid ducimus
                                                    quidem quasi in ab maxime quas nobis! </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="flex items-center">
                                        <div class="text-center w-[35%] text-colorZinnwal">
                                            <div class="w-10 h-10 md:w-20 md:h-20 mx-auto">
                                                <img class="w-full h-full rounded-full"
                                                    src="{{ asset('image/produk1.jpg') }}" alt="">
                                            </div>
                                            <h4 class="text-sm font-Instrument font-semibold mt-3">Antonio</h4>
                                            <p class="text-xs font-Instrument font-normal">Kab. Magelang</p>
                                        </div>
                                        <div class="w-[65%]">
                                            <div class="pr-7">
                                                <i class="fa fa-quote-left text-colorZinnwal"></i>
                                                <p class="text-xs md:text-base font-Instrument text-colorZinnwal">Lorem
                                                    ipsum dolor
                                                    sit
                                                    amet consectetur
                                                    adipisicing elit.
                                                    Dicta fugiat aliquid ducimus
                                                    quidem quasi in ab maxime quas nobis! </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end testimoni --}}
    <!-- start footer -->
    <div
        class="px-5 p-5 md:pb-5 md:pt-14 bg-colorSealBrown md:flex md:justify-between md:px-[175px] md:gap-7 text-[#FCFAEE]">
        <div class="grid grid-cols-1 md:flex md:justify-around mb-10 w-full">
            <div class="">
                <div class="mb-3 md:justify-start">
                    <h4 class="text-3xl font-semibold font-poppins">AG Bata</h4>
                </div>
                <div class="grid font-poppins text-[#FCFAEE] gap-2 text-sm">
                    <div class="flex gap-2 items-center">
                        <img class="w-5 h-5" src="{{ asset('image/wa.png') }}" alt="">
                        <a href="" class="hover:text-colorWood transition delay-100 duration-300 ease-in-out">
                            085647151215</a>
                    </div>
                    <div class="flex gap-2 items-center">
                        <img class="w-5 h-5" src="{{ asset('image/instagram.png') }}" alt="">
                        <a href="" class="hover:text-colorWood transition delay-100 duration-300 ease-in-out">
                            bata-ag</a>
                    </div>
                    <div class="flex gap-2 items-center">
                        <img class="w-5 h-5" src="{{ asset('image/email.png') }}" alt="">
                        <a href="" class="hover:text-colorWood transition delay-100 duration-300 ease-in-out">
                            bata-ag@gmail.com</a>
                    </div>
                </div>
            </div>
            <div class="mt-8 md:mt-0">
                <h3 class="font-semibold text-base font-poppins mb-3"><span
                        class="border-b-2 border-[#FCFAEE]">Maps</span></h3>
                <iframe class="w-full md:h-60 y-2"
                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3955.2263043144353!2d110.16998307476348!3d-7.550283992463374!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zN8KwMzMnMDEuMCJTIDExMMKwMTAnMjEuMiJF!5e0!3m2!1sid!2sid!4v1729506327158!5m2!1sid!2sid"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="mt-8 md:mt-0  text-[16px] md:text-start md:flex md:justify-center">
                <div class="footer">
                    <h3 class="font-semibold text-base font-poppins mb-3"><span
                            class="border-b-2 border-[#FCFAEE]">Produk Kami</span></h3>
                    <div class="grid gap-y-2 font-normal">
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Overview</a>
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Pricing</a>
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Customer
                            stories</a>
                    </div>
                </div>
            </div>
            <div class="mt-8 md:mt-0  text-[16px] md:text-start md:flex md:justify-center">
                <div class="footer">
                    <h3 class="font-semibold text-base font-poppins mb-3"><span
                            class="border-b-2 border-[#FCFAEE]">Quick Link</span></h3>
                    <div class="grid gap-y-2 font-normal">
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Home</a>
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Tentang Kami</a>
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Produk</a>
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Kontak Kami</a>
                        <a href="" class="text-sm font-poppins"><i class="fa fa-chevron-right text-xs"></i>
                            Blog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <hr class="bg-colorPeach md:hidden"> --}}
    {{-- <div class="bg-colorSealBrown md:flex md:items-center md:justify-between px-6 md:px-[175px] md:py-5">
        <div class="text-center md:flex md:gap-5 md:text-right md:px-0">
            <p class="text-white mb-4 text-sm font-poppins font-thin md:mb-0">Copyright © 2024 AG Bata. All rights
                reserved</p>
        </div>
    </div> --}}
    <!-- end footer -->
    <!-- start phone -->
    <div class="phone">
        <div
            class="hover:-translate-y-3 right-0 duration-300 transition ease-in-out delay-150 flex items-center gap-2 fixed cursor-pointer shadow-md z-[100] bottom-10 p-3 bg-[#24cd3d] hover:bg[#6BCC7AFF] font-poppins rounded-bl-2xl rounded-tl-2xl text-white text-sm">
            <img class="w-7" src="{{ asset('image/wa.png') }}" alt="">
            <p>Hubungi Kami</p>
        </div>
    </div>
    <!-- end phone -->
    <!-- end sponsor -->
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
    <script>
        AOS.init();
    </script>
    <script>
        $(document).scroll(() => {
            // alert('top-button');
            $('.header').toggleClass('shadow-lg', $(this).scrollTop() > $('.header').height());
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
                769: {
                    slidesPerView: 4,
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
        // $('.dropdown-menu relative group').on('click', function(){
        //     var index=($(this).index());
        //     $('#list-data-menu').children('li');
        //     var data_li = $('#list-data-menu').children('li');
        //     data_li.each(function(i){
        //         if(i == index){
        //             data_li[i].children[1].classList.toggle('hidden');
        //         } else {
        //             data_li[i].children[1].classList.add('hidden');
        //         }
        //     });
        // });
        $('#bar-menu').on('click', function() {
            // alert('hai');
            $('.fa-bars').toggleClass("fa-times");
            $('#menu-list').toggleClass('hidden');
        });
        // $('.fa-bars').toggleClass('fa-bars', function(){
        //     'fa-bars'
        // });
        // const swiper = new Swiper('.swiper', {
        //     // Optional parameters
        //     direction: 'horizontal',
        //     loop: true,
        //     autoplay: {
        //         delay: 1000,
        //     },

        //     // If we need pagination
        //     pagination: {
        //         el: '.swiper-pagination',
        //     },

        //     // Navigation arrows
        //     navigation: {
        //         nextEl: '.swiper-button-next',
        //         prevEl: '.swiper-button-prev',
        //     },

        //     // And if we need scrollbar
        //     scrollbar: {
        //         el: '.swiper-scrollbar',
        //     },
        //     breakpoints: {
        //         // when window width is >= 769px
        //         769: {
        //             slidesPerView: 3,
        //             spaceBetween: 1
        //         },
        //         415: {
        //             slidesPerView: 1,
        //             spaceBetween: 10
        //         },
        //         400: {
        //             slidesPerView: 1,
        //             spaceBetween: 10
        //         },

        //     }
        // });
    </script>
</body>

</html>
<!-- <script>
    var swiper = new Swiper(".mySwiperOur", {
        navigation: {
            nextEl: ".our-right",
            prevEl: ".our-left",
        },
        autoplay: {
            delay: 1000,
        },
        breakpoints: {
            // when window width is >= 769px
            769: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            415: {
                slidesPerView: 1,
                spaceBetween: 10
            },
            400: {
                slidesPerView: 1,
                spaceBetween: 10
            },

        }
    });
</script> -->
