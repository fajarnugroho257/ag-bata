@include('bata_ag.website.header')
{{-- start order --}}
<div class="bg-white py-5 md:py-10 px-10 md:px-20 lg:px-28">
    <div class="mb-4 md:mb-6">
        <div class="font-poppins text-xs md:text-base text-colorSealBrown">
            <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
            <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> Galery</a>
        </div>
    </div>
    <div class="flex items-center">
        <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
        <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
            Galery
        </h4>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 md:gap-4 gap-3 mt-7 md:mt-14">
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
{{-- end order --}}
@include('bata_ag.website.footer')
