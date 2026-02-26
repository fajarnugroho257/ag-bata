@include('bata_ag.website.header')
{{-- start order --}}
<div class="bg-white py-5 md:py-10 px-10 md:px-20 lg:px-28">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> Cara
                Pesan</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Daftar Produk
        </h4>
    </div>
    <div class="border-2 border-colorSealBrown mt-7">
        <p class="font-Instrument text-colorSealBrown text-lg text-justify pt-8 px-6">{{ $pref->pref_value }}</p>
        <div class="flex gap-3 pb-8 px-6">
            <a href="https://api.whatsapp.com/send?phone=+{{ $whatsapp->pref_value }}&text=Halo UD AG Bata , Bisa meminta informasi lebih lanjut?"
                class="mt-5 bg-[#24cd3d] hover:bg-[#41e85a] flex gap-3 text-white font-poppins justify-center p-2 md:py-3 rounded-md">
                <img class="w-5 h-5 md:w-7 md:h-7" src="{{ asset('image/wa.png') }}" alt="">
                <p class="">{{ $whatsapp->pref_value }}</p>
            </a>
        </div>
    </div>
</div>
{{-- end order --}}
@include('bata_ag.website.footer')
