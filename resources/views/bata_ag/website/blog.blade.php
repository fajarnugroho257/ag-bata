@include('bata_ag.website.header')
{{-- start order --}}
<div class="bg-white py-5 md:py-10 px-10 md:px-[175px]">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> Artikel</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Artikel
        </h4>
    </div>
    <div class="mt-7">
        <div class="md:grid md:grid-cols-3 md:gap-4 text-colorZinnwal font-poppins">
            <div class="mb-5 md:mb-0 bg-gray-50 rounded-md overflow-hidden border shadow-md hover:-translate-y-3 duration-300 transition ease-in-out delay-150 cursor-pointer">
                <div class="w-full h-52 md:w-full md:h-52 relative">
                    <img src="{{ asset('image/4.jpg') }}" alt="" class="w-full h-full">
                </div>
                <div class="pt-4 px-4">
                    <div class="text-white text-[10px] bg-colorSealBrown w-fit p-1 rounded-sm font-poppins">Posted At : 04 November 2025</div>
                    <div class="title">
                        <a href="" class="block hover:text-colorWood transition ease-in-out text-base  md:text-lg font-semibold text-justify mt-2 leading-5 md:leading-6">Menyelami Keindahan Arsitektur dengan Bata Tempel Bevel UD SSJ 24 x 7 cm: Solusi Berkualitas untuk Fasad Bangunan Tinggi</a>
                    </div>
                    <div class="description">
                        <hr class=" my-2">
                        <p class="text-justify text-sm md:text-base">Fasad bangunan memiliki peran yang sangat penting dalam menentukan kesan pertama sebuah struktur. Oleh karena itu, pemilihan material untuk fasad</p>
                    </div>
                </div>
                <hr class=" mt-2">
                <div class="py-2 px-4 flex justify-between items-center">
                    <div class="text-xs md:text-sm">
                        <i class="fa fa-eye"></i> 150
                    </div>
                    <a href="" class="hover:bg-colorWood transition ease-in-out bg-colorSealBrown text-white px-3 py-2 block w-fit rounded-md text-sm md:text-base" >Selengkapnya <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

</div>
{{-- end order --}}
@include('bata_ag.website.footer')
