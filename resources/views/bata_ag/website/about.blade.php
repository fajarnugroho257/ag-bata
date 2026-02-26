@include('bata_ag.website.header')
{{-- start order --}}
<div class="bg-white py-5 md:py-10 px-10 md:px-20 lg:px-28">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> Tentang Kami</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Tentang Kami
        </h4>
    </div>
    <div class="mt-7 md:flex md:gap-10">
        <div class="font-Instrument text-lg text-colorZinnwal text-justify w-full md:w-[70%]">
            {!! $about_me->description !!}
        </div>
        <div class="flex justify-center h-[650px] mt-3 md:mt-0 w-full md:w-[30%] ">
            <!-- Tempelkan kode embed Instagram di sini -->
            <blockquote class="instagram-media mx-auto w-1/2 h-auto"
                data-instgrm-permalink="https://www.instagram.com/reel/DBq3th5SsZg/?utm_source=ig_embed&amp;utm_campaign=loading"
                data-instgrm-version="14" style="">
                <a href="https://www.instagram.com/reel/DBq3th5SsZg/?utm_source=ig_embed&amp;utm_campaign=loading"></a>
            </blockquote>
            <script async src="//www.instagram.com/embed.js"></script>
        </div>
    </div>


</div>
{{-- end order --}}
@include('bata_ag.website.footer')
