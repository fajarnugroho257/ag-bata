@include('bata_ag.website.header')
{{-- start produk --}}
<div class="bg-white py-5 px-10 md:px-20 lg:px-28">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> Produk</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Daftar Produk
        </h4>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mt-8">
        @forelse ($rs_produk as $item)
            <div class="bg-white w-full rounded-md overflow-hidden shadow-xl">
                <div class="img flex justify-center w-full h-56">
                    <img class="w-full" src="{{ asset('image/produk_kami/title/' . $item->produk_image) }}"
                        alt="{{ $item->produk_name }}">
                </div>
                <div class="p-3 pb-7">
                    <h4 class="font-poppins font-semibold text-xl text-colorZinnwal mb-1">{{ $item->produk_name }}
                    </h4>
                    <hr class="bg-colorZinnwal h-[2px]">
                    <div class="rating mt-3 flex justify-between">
                        <p class="font-poppins text-base">Rating</p>
                        <div class="flex gap-2">
                            @for ($i = 0; $i < $item->produk_rating; $i++)
                                <i class="fa fa-star text-yellow-300"></i>
                            @endfor
                        </div>
                    </div>
                    <div class="rating mt-2 flex justify-between">
                        <p class="font-poppins text-base">Harga</p>
                        <p class="font-poppins text-base font-semibold">Rp
                            {{ number_format($item->produk_harga, 0, ', ', '.') }}</p>
                    </div>
                    <div class="rating mt-2 flex justify-between mb-4">
                        <p class="font-poppins text-base">Ukuran</p>
                        <p class="font-poppins text-base font-semibold">{{ $item->produk_ukuran }}</p>
                    </div>
                    <div>
                        <a href="{{ route('detail-produk', ['slug' => $item->slug]) }}"
                            class="bg-colorSealBrown hover:bg-colorWood text-[#FCFAEE] font-poppins text-lg block text-center py-1 mt-3 rounded-sm transition delay-100 duration-300 ease-in-out">Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Data tidak ada..</p>
        @endforelse
    </div>
</div>
{{-- end produk --}}
@include('bata_ag.website.footer')
