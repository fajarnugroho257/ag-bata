@include('bata_ag.website.header')
{{-- start detail --}}
<div class="bg-white py-5 px-10 md:px-20 lg:px-28">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a href="{{ route('daftar-produk', ['semua-produk']) }}"><i class="fa fa-chevron-right"></i> Produk</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> {{ $detail->produk_name }}</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Detail Produk
        </h4>
    </div>
    <div class="block lg:flex md:justify-between mt-7 md:mt-9 gap-6">
        <div class="border-2 md:border-2 border-colorSealBrown p-5 w-full lg:w-1/2">
            <div class="w-full h-56 md:h-72">
                <img class="w-full h-full" src="{{ asset('image/produk_kami/title/' . $detail->produk_image) }}"
                    alt="">
            </div>
            <div class="pt-4 ">
                <div class="swiper detailProduk">
                    <div class="swiper-wrapper">
                        @foreach ($rs_img as $img)
                            <div class="swiper-slide">
                                <div
                                    class="w-10 h-10 md:w-20 md:h-20 rounded-md overflow-hidden border-2 border-colorSealBrown">
                                    <a href="{{ asset($img->image_path . '/' . $img->image_name) }}"
                                        data-fancybox="gallery" data-caption="{{ $img->image_name }}">
                                        <img class="w-full h-full"
                                            src="{{ asset($img->image_path . '/' . $img->image_name) }}"
                                            alt="{{ $img->image_name }}">
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5 lg:mt-0 border-2 md:border-2 border-colorSealBrown p-5 w-full lg:w-1/2">
            <h4 class="font-semibold font-poppins md:text-lg text-base text-colorSealBrown"><span
                    class="border-b-2 border-colorSealBrown">{{ $detail->kategori->kategori_name }}</span></h4>
            <h4 class="mt-3 font-normal font-Instrument md:text-lg text-base text-colorSealBrown" id="produk_name">
                {{ $detail->produk_name }}
            </h4>
            <h4 class="mt-4 font-semibold font-poppins md:text-lg text-base text-colorSealBrown"><span
                    class="border-b-2 border-colorSealBrown">Deskripsi</span></h4>
            <p class="mt-3 font-Instrument text-colorSealBrown text-sm text-justify md:text-base">
                {{ $detail->produk_deskripsi }}</p>
            <h4 class="mt-4 font-semibold font-poppins md:text-lg text-base text-colorSealBrown"><span
                    class="border-b-2 border-colorSealBrown">Atur Jumlah</span></h4>
            <div class="flex mt-4">
                <div id="minus"
                    class="bg-colorSealBrown hover:bg-colorWood px-2 py-1 border-colotext-colorSealBrown rounded-tl-lg rounded-bl-lg font-poppins text-xl text-white cursor-pointer">
                    -</div>
                <div id="result"
                    class="border-t border-b border-colotext-colorSealBrown px-2 py-1 font-poppins text-lg text-colorSealBrown">
                    0</div>
                <div id="plus"
                    class="bg-colorSealBrown hover:bg-colorWood px-2 py-1 border-colotext-colorSealBrown rounded-tr-lg rounded-br-lg font-poppins text-xl text-white cursor-pointer">
                    +
                </div>
            </div>
            {{-- https://api.whatsapp.com/send?phone=+6285801898315&text=Halo UD AG Bata , Saya Tertarik Dengan%0AProduk : {{ $detail->produk_name }} %0ASebanyak :  --}}
            <a href="javascript:;" target="blank" id="kirim"
                class="mt-5 bg-[#24cd3d] hover:bg-[#41e85a] flex gap-3 text-white font-poppins justify-center p-2 md:py-3 rounded-md">
                <img class="w-5 h-5 md:w-7 md:h-7" src="{{ asset('image/wa.png') }}" alt="">
                <p class="">Pesan Sekarang</p>
            </a>
        </div>
    </div>
</div>
{{-- produk lainnya --}}
<div class="bg-slate-100 py-5 md:py-10 px-10 md:px-20 lg:px-28">
    <div class="mt-8">
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Produk Lainnya
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mt-8">
            @foreach ($rs_lain as $lain)
                <div class="bg-white w-full rounded-md overflow-hidden shadow-xl">
                    <div class="img flex justify-center w-full h-56">
                        <img class="w-full" src="{{ asset('image/produk_kami/title/' . $lain->produk_image) }}"
                            alt="">
                    </div>
                    <div class="p-3 pb-7">
                        <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">{{ $lain->produk_name }}
                        </h4>
                        <hr class="bg-colorZinnwal h-[2px]">
                        <div class="rating mt-3 flex justify-between">
                            <p class="font-poppins text-base">Rating</p>
                            <div class="flex gap-2">
                                @for ($i = 0; $i < $lain->produk_rating; $i++)
                                    <i class="fa fa-star text-yellow-300"></i>
                                @endfor
                            </div>
                        </div>
                        <div class="rating mt-2 flex justify-between">
                            <p class="font-poppins text-base">Harga</p>
                            <p class="font-poppins text-base font-semibold">Rp
                                {{ number_format($lain->produk_harga, 0, ', ', '.') }}</p>
                        </div>
                        <div class="rating mt-2 flex justify-between mb-4">
                            <p class="font-poppins text-base">Ukuran</p>
                            <p class="font-poppins text-base font-semibold">{{ $lain->produk_ukuran }}</p>
                        </div>
                        <div>
                            <a href="{{ route('detail-produk', ['slug' => $lain->slug]) }}"
                                class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
@section('javascript')
    <script>
        $("#plus").on("click", function() {
            let number = $('#result').html();
            let resNumber = parseInt(number);
            resNumber = resNumber + 1;
            $('#result').html(resNumber);
        });
        $("#minus").on("click", function() {
            let number = $('#result').html();
            if (number <= 0) {
                return;
            }
            let resNumber = parseInt(number);
            resNumber = resNumber - 1;
            $('#result').html(resNumber);
        });
        // kirim
        $("#kirim").on("click", function() {
            let produk_name = '{{ $detail->produk_name }}';
            let quantity = $('#result').html();
            let resQuantity = parseInt(quantity);
            let phone = '6285801898315';
            const message =
                `Halo UD AG Bata, Saya Tertarik Dengan%0AProduk : ${produk_name} %0ASebanyak : ${resQuantity}`;
            const whatsappURL = `https://api.whatsapp.com/send?phone=${encodeURIComponent(phone)}&text=${message}`;
            document.getElementById('kirim').setAttribute('href', whatsappURL);
        });
    </script>
@endsection
{{-- end produk lainnya --}}
{{-- end detail --}}
@include('bata_ag.website.footer')
