@include('bata_ag.website.header')
{{-- start order --}}
<div class="bg-white py-5 md:py-10 px-10 md:px-20 lg:px-28">
    <div data-aos="fade-right" data-aos-duration="1500">
        <div class="mb-4 md:mb-6">
            <div class="font-poppins text-xs md:text-base text-colorSealBrown">
                <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
                <a href="{{ route('artikel') }}"><i class="fa fa-chevron-right"></i> Artikel</a>
                <a class="font-semibold" href="javascript:;"><i class="fa fa-chevron-right"></i> {{ $detail->artikel_title }}</a>
            </div>
        </div>
        <div class="flex items-center">
            <div class="w-5 h-9 md:w-7 md:h-11 bg-colorSealBrown rounded-md mr-3"></div>
            <div class="flex justify-between w-full">
                <h4 class=" text-center font-poppins text-colorSealBrown text-xl font-normal md:text-3xl md:font-semibold">
                    Detail Artikel
                </h4>
                <a href="{{ route('artikel') }}" class="font-poppins bg-colorSealBrown text-white text-xs flex justify-center items-center px-3 rounded-sm gap-1"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>
    <div data-aos="fade-left" data-aos-duration="1500">
        <div class="mt-7 md:flex md:gap-10">
            <div class="font-Instrument text-lg text-colorZinnwal text-justify w-full md:w-[75%]">
                <img src="{{ asset($detail->artikel_path . '/' . $detail->artikel_name) }}" alt="{{ $detail->artikel_title }}" class="w-full h-52 md:h-[400px] cursor-pointer">
                <div class="title">
                    <h1 class="block hover:text-colorWood transition ease-in-out cursor-pointer text-colorZinnwal text-lg md:text-2xl font-semibold text-justify mt-2 leading-7 md:leading-8">{{ $detail->artikel_title }}</h1>
                </div>
                <div class="devider">
                    <div class="font-poppins text-xs md:text-base my-2 flex justify-between">
                        <div>
                            <i class="fa fa-calendar text-colorSealBrown"></i> {{ \Carbon\Carbon::parse($detail->artikel_date)->locale('id')->timezone('Asia/Jakarta')->translatedFormat('l, d F Y H:i') }}
                        </div>
                        <div>
                            <i class="fa fa-eye text-colorSealBrown"></i> {{ $detail->artikel_views }}
                        </div>
                    </div>
                    <div class="w-full h-1 my-2 bg-colorSealBrown rounded-md"></div>
                </div>
                <div class="description">
                    <p class="text-justify text-base md:text-lg indent-8">{!! $detail->artikel_desc !!}</p>
                </div>
            </div>
            <div class="mt-3 md:mt-0 w-full md:w-[25%] ">
                <div class="flex items-center">
                    <div class="w-3 h-7 md:w-5 md:h-9 bg-colorSealBrown rounded-md mr-3"></div>
                    <h4 class=" text-center font-poppins text-colorSealBrown text-lg font-normal md:text-xl md:font-semibold">
                        Artikel Lainnya
                    </h4>
                </div>
                <div class="my-3">
                    @foreach ($rs_lain as $lain)
                        <div class="bg-gray-50 rounded-md overflow-hidden border cursor-pointer" onclick="window.location.href='{{ route('detail-artikel', $lain->artikel_slug) }}'">
                            <div class="w-full h-52 md:w-full md:h-52 relative">
                                <img src="{{ asset($lain->artikel_path . '/' . $lain->artikel_name) }}" alt="{{ $lain->artikel_title }}" class="w-full h-full">
                            </div>
                            <div class="pt-0 px-3">
                                <div class="title">
                                    <a href="{{ route('detail-artikel', $lain->artikel_slug) }}" class="font-poppins block hover:text-colorWood transition ease-in-out text-xs  md:text-sm font-semibold text-justify my-2 leading-2 md:leading-4">{{ $lain->artikel_title }}</a>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4">
                    @endforeach
                </div>
            </div>
        </div>
    </div>


</div>
{{-- end order --}}
@include('bata_ag.website.footer')
