@include('bata_ag.website.header')
<!-- hero section -->
<div class="relative overflow-hidden h-fit md:h-bg ">
    <div class="swiper mySwiperBackground w-full h-72 md:h-full">
        <div class="swiper-wrapper ">
            @foreach ($rs_hero as $hero)
                <div class="swiper-slide bg-no-repeat bg-cover" style="background-image: url('{{ asset($hero->image_path . '/' . $hero->image_name) }}')">
                    <div class="h-full w-full flex justify-center items-center">
                        <div class="text-white text-center mx-14 md:mx-12">
                            <h1 class="text-2xl md:text-[75px] font-poppins font-semibold md:mb-7">{{ $hero->title }} </h1>
                            <h1 class="text-lg md:text-[50px] font-poppins font-semibold leading-snug">{{ $hero->sub_title }}</h1>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="absolute left-9 md:left-20 top-[45%] -translate-x-1/2 z-10 cursor-pointer">
        <div
            class="bgrn-left w-7 h-7 md:w-12 md:h-12 hover:bg-colorWood bg-colorSealBrown rounded-full flex items-center justify-center">
            <i class="text-white fa fa-angle-left text-2xl"></i>
        </div>
    </div>
    <div class="absolute right-9 md:right-20 top-[45%] translate-x-1/2 z-10 cursor-pointer">
        <div
            class="bgrn-right w-7 h-7 md:w-12 md:h-12 hover:bg-colorWood bg-colorSealBrown rounded-full flex items-center justify-center">
            <i class="text-white fa fa-angle-right text-2xl"></i>
        </div>
    </div>
</div>
<!-- end hero section -->
{{-- start about --}}
<div class="bg-white py-10 px-10 md:py-14 md:px-20 lg:py-20 lg:px-28">
    <div data-aos="fade-up" data-aos-duration="1500">
        <div class="flex items-center">
            <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
            <h2 class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold"> Tentang <span class="border-b-2 md:border-b-4 border-colorZinnwal">Kami</span> </h2>
        </div>
        <div class="md:flex gap-5  md:mt-6">
            <div class="text-justify text-md md:w-[60%]">
                <div class="font-Instrument mt-5 md:w-[90%]">
                    {!! $about_me->description !!}
                </div>
            </div>
            <div class="w-full mt-5 h-52 md:w-[40%] md:h-auto shadow-2xl">
                <iframe class="w-full h-full" src="{{ $youtube->pref_value }}"
                    title="Tentang Kami tentang bata tempel bata tempel dinding tempelan dinding" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>

</div>
{{-- end about --}}
{{-- start kenapa --}}
<div class="bg-slate-100 py-10 px-10 md:py-14 md:px-20 lg:py-20 lg:px-28">
    <div data-aos="fade-right" data-aos-duration="1500">
        <div class="flex items-center">
            <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
            <h2 class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">Kenapa Harus <span class="border-b-2 md:border-b-4 border-colorZinnwal">Kami</span> ?
            </h2>
        </div>
        <div class="grid gap-5 md:gap-10 grid-cols-1 lg:flex lg:justify-between mt-7 md:mt-14">
            @foreach ($rs_why as $why)
                <div
                    class="bg-white border-2 border-colorZinnwal py-5 px-5 w-80 md:w-full mx-auto md:mx-0 rounded-md hover:-translate-y-3 duration-300 transition ease-in-out delay-150">
                    <div class="img flex justify-center py-2 md:py-5 w-full h-16 md:h-32">
                        <img class="w-12 md:w-28" src="{{ asset($why->image_path . '/' . $why->image_name) }}"
                            alt="{{ $why->description }}">
                    </div>
                    <h3 class="font-Instrument text-sm md:text-base mb-0 md:mb-2 font-semibold text-colorZinnwal text-center uppercase">
                        {{ $why->title }}</h3>
                    <p class="text-colorZinnwal font-Instrument text-xs md:text-sm text-justify">{{ $why->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
{{-- end kenapa --}}
{{-- start produk --}}
<div class="bg-white py-10 px-10 md:py-14 md:px-20 lg:py-20 lg:px-28">
    <div data-aos="fade" data-aos-duration="1500">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
                <h2 class="font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
                    Produk <span class="border-b-2 md:border-b-4 border-colorZinnwal">Kami</span>
                </h2>
            </div>
            <div class="flex gap-3">
                <button class="prod-left bg-colorSealBrown h-8 w-8 md:h-12 md:w-12 rounded-full hover:bg-colorWood transition delay-50 duration-300 ease-in-out text-[#FCFAEE]">
                    <i class="fa fa-arrow-left"></i>
                </button>
                <button class="prod-right bg-colorSealBrown h-8 w-8 md:h-12 md:w-12 rounded-full hover:bg-colorWood transition delay-50 duration-300 ease-in-out text-[#FCFAEE]">
                    <i class="fa fa-arrow-right"></i>
                </button>
            </div>
        </div>
        <div class="flex md:justify-between mt-14">
            <div class="swiper mySwiperProduk">
                <div class="swiper-wrapper">
                    @foreach ($rs_produk as $item)
                        <div class="swiper-slide bg-slate-50 w-full rounded-md overflow-hidden">
                            <div class="img flex justify-center w-full h-36 md:h-40 lg:h-56">
                                <img class="w-full" src="{{ asset('image/produk_kami/title/' . $item->produk_image) }}"
                                    alt="{{ $item->produk_name }}">
                            </div>
                            <div class="p-3 pb-7">
                                <h3 class="font-poppins font-semibold text-sm md:text-base lg:text-lg text-colorZinnwal mb-1">
                                    {{ $item->produk_name }}
                                </h3>
                                <hr class="bg-colorZinnwal h-[2px]">
                                <div class="rating mt-3 flex justify-between">
                                    <p class="font-poppins text-xs md:text-sm lg:text-base">Rating</p>
                                    <div class="flex gap-2">
                                        @for ($i = 0; $i < $item->produk_rating; $i++)
                                            <i class="fa fa-star text-xs md:text-sm lg:text-base text-yellow-300"></i>
                                        @endfor
                                    </div>
                                </div>
                                <div class="rating mt-2 flex justify-between">
                                    <p class="font-poppins text-xs md:text-sm lg:text-base">Harga</p>
                                    <p class="font-poppins text-xs md:text-sm lg:text-base font-semibold">Rp
                                        {{ number_format($item->produk_harga, 0, ', ', '.') }}</p>
                                </div>
                                <div class="rating mt-2 flex justify-between mb-4">
                                    <p class="font-poppins text-xs md:text-sm lg:text-base">Ukuran</p>
                                    <p class="font-poppins text-xs md:text-sm lg:text-base font-semibold">{{ $item->produk_ukuran }}</p>
                                </div>
                                <div>
                                    <a href="{{ route('detail-produk', ['slug' => $item->slug]) }}"
                                        class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-sm md:text-base lg:text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
{{-- end produk --}}
{{-- start client --}}
<div class="bg-colorSealBrown py-10 px-10 md:py-14 md:px-20 lg:py-20 lg:px-28">
    <div data-aos="fade" data-aos-duration="1500">
        <div class="lg:flex lg:justify-between grid grid-cols-2 gap-3">
            <div class="bg-slate-100 font-poppins text-center rounded-lg flex justify-between p-6 md:p-5 w-auto lg:w-64 items-center">
                <div class="w-9 h-9 md:w-16 md:h-16 lg:w-20 lg:h-20">
                    <img class="w-full h-full" src="{{ asset('image/terjual.png') }}" alt="">
                </div>
                <div class="w-[1px] h-[80%] bg-colorSealBrown"></div>
                <div class="font-poppins text-colorSealBrown text-center">
                    <h1 class="text-sm md:text-xl lg:text-2xl xl:3xl font-bold">1000+</h1>
                    <h1 class="text-sm md:text-base lg:text-lg font-semibold">Terjual</h1>
                </div>
            </div>
            <div
                class="bg-slate-100 font-poppins text-center rounded-lg flex justify-between p-6 md:p-5 w-auto lg:w-64 items-center">
                <div class="w-9 h-9 md:w-16 md:h-16 lg:w-20 lg:h-20">
                    <img class="w-full h-full" src="{{ asset('image/kustomer.png') }}" alt="">
                </div>
                <div class="w-[1px] h-[80%] bg-colorSealBrown"></div>
                <div class="font-poppins text-colorSealBrown text-center">
                    <h1 class="text-sm md:text-xl lg:text-2xl xl:3xl font-bold">1000+</h1>
                    <h1 class="text-sm md:text-base lg:text-lg font-semibold">Order</h1>
                </div>
            </div>
            <div
                class="bg-slate-100 font-poppins text-center rounded-lg flex justify-between p-6 md:p-5 w-auto lg:w-64 items-center">
                <div class="w-9 h-9 md:w-16 md:h-16 lg:w-20 lg:h-20">
                    <img class="w-full h-full" src="{{ asset('image/project-bata.png') }}" alt="">
                </div>
                <div class="w-[1px] h-[80%] bg-colorSealBrown"></div>
                <div class="font-poppins text-colorSealBrown text-center">
                    <h1 class="text-sm md:text-xl lg:text-2xl xl:3xl font-bold">100+</h1>
                    <h1 class="text-sm md:text-base lg:text-lg font-semibold">Project</h1>
                </div>
            </div>
            <div
                class="bg-slate-100 font-poppins text-center rounded-lg flex justify-between p-6 md:p-5 w-auto lg:w-64 items-center">
                <div class="w-9 h-9 md:w-16 md:h-16 lg:w-20 lg:h-20">
                    <img class="w-full h-full" src="{{ asset('image/toko-bata.png') }}" alt="">
                </div>
                <div class="w-[1px] h-[80%] bg-colorSealBrown"></div>
                <div class="font-poppins text-colorSealBrown text-center">
                    <h1 class="text-sm md:text-xl lg:text-2xl xl:3xl font-bold">100+</h1>
                    <h1 class="text-sm md:text-base lg:text-lg font-semibold">Agent</h1>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- end client --}}
{{-- start testimoni --}}
<div class="bg-slate-100 py-10 px-10 md:py-14 md:px-20 lg:py-20 lg:px-28">
    <div data-aos="fade-right" data-aos-duration="1500">
        <div class="flex items-center">
            <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
            <h4 class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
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
                <div class=" bg-white shadow-lg rounded-tr-[50px] rounded-bl-[50px] rounded-tl-lg rounded-br-lg py-7 ">
                    <div class="swiper mySwiperTesti">
                        <div class="swiper-wrapper">
                            @foreach ($rs_testi as $testi)
                                <div class="swiper-slide">
                                    <div class="flex items-center">
                                        <div class="text-center w-[35%] md:w-[25%] text-colorZinnwal">
                                            <div class="w-10 h-10 md:w-20 md:h-20 mx-auto">
                                                <img class="w-full h-full rounded-full"
                                                    src="{{ asset('image/produk1.jpg') }}" alt="">
                                            </div>
                                            <h4 class="text-sm font-Instrument font-semibold mt-3">{{ $testi->nama }}
                                            </h4>
                                            <p class="text-xs font-Instrument font-normal">{{ $testi->alamat }}</p>
                                        </div>
                                        <div class="w-[65%] md:w-[75%]">
                                            <div class="pr-7">
                                                <i class="fa fa-quote-left text-colorZinnwal"></i>
                                                <p
                                                    class="text-xs md:text-base font-Instrument text-colorZinnwal text-justify w-full md:w-[90%]">
                                                    {{ $testi->testimoni }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- end testimoni --}}
{{-- start galery --}}
<div class="bg-white py-10 px-10 md:py-14 md:px-20 lg:py-20 lg:px-28">
    <div data-aos="fade-right" data-aos-duration="1500">
        <div class="flex items-center">
            <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
            <h4 class=" text-center font-poppins text-colorZinnwal text-xl font-normal md:text-3xl md:font-semibold">
                Galery
            </h4>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 md:gap-4 gap-3 mt-5 md:mt-14">
            @foreach ($rs_galery as $galery)
                <div class="w-auto h-20 md:h-44 cursor-pointer">
                    <a href="{{ asset($galery->image_path . '/' . $galery->image_name) }}" data-fancybox="gallery"
                        data-caption="{{ $galery->deskripsi }}">
                        <img class="w-full h-full" src="{{ asset($galery->image_path . '/' . $galery->image_name) }}"
                            alt="{{ $galery->deskripsi }}">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
{{-- end galery --}}
@include('bata_ag.website.footer')
