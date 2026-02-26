@include('bata_ag.website.header')
{{-- start order --}}
<div class="bg-white py-5 md:py-10 px-10 md:px-[175px]">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a href="{{ route('blog') }}"><i class="fa fa-chevron-right"></i> Artikel</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> Judul Artikel</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Detail Artikel
        </h4>
    </div>
    <div class="mt-7 md:flex md:gap-10">
        <div class="font-Instrument text-lg text-colorZinnwal text-justify w-full md:w-[70%]">
            <img src="{{ asset('image/4.jpg') }}" alt="" class="w-full h-52 md:h-[400px] cursor-pointer">
            <div class="title">
                <h1 class="block hover:text-colorWood transition ease-in-out cursor-pointer text-colorZinnwal text-lg md:text-2xl font-semibold text-justify mt-2 leading-7 md:leading-8">Menyelami Keindahan Arsitektur dengan Bata Tempel Bevel UD SSJ 24 x 7 cm: Solusi Berkualitas untuk Fasad Bangunan Tinggi</h1>
            </div>
            <div class="description">
                <hr class=" my-2">
                <p class="text-justify text-base md:text-lg">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Iusto iste doloribus, eligendi vel, expedita sed saepe, quidem molestias earum quisquam architecto est neque qui unde odio! Aperiam ex modi delectus dolorum fugit, debitis ullam? Numquam culpa ab debitis obcaecati quis quidem doloremque architecto dolor ex eaque natus harum magni dicta dolore, itaque eius mollitia veritatis corporis inventore, magnam explicabo ullam porro sint commodi? Modi odio rem similique illo pariatur, quia totam sapiente voluptatibus deleniti, sequi neque at commodi natus laudantium est hic nesciunt? Quo ipsam voluptas praesentium minus blanditiis placeat distinctio, dicta illum aliquid nesciunt consequatur. Autem reiciendis fuga magnam.</p>
            </div>
        </div>
        <div class="flex justify-center h-[650px] mt-3 md:mt-0 w-full md:w-[30%] ">
            
        </div>
    </div>


</div>
{{-- end order --}}
@include('bata_ag.website.footer')
