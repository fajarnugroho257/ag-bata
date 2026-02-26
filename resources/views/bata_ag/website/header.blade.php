<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title_meta }} | AG Expo Bata Tempel & Bata Merah di Magelang - Bata Tempel Tempuran</title>
    <link rel="icon" href="{{ asset('/favicon.ico') }}" type="image/png">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-KTXBX0LVLY"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-KTXBX0LVLY');
    </script>
    @php
        $Prefence = App\Models\bataag\Preference::where('pref_name', 'meta_data')->first();
        $wa = App\Models\bataag\Preference::where('pref_name', 'whatsapp')->first();
    @endphp
    <meta name="google-site-verification" content="yh0c6bT0c59vr5eFWFbDQY76Rwaazcfhl7wzFX2BY0w" />
    <meta name="author" content="https://www.instagram.com/ag.batatempel/" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title_meta }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <meta name="twitter:image" content="https://ag-bata.com/image/produk_kami/title/bata%20tempel%20dengan%20motif%20derabut%20kelapa%20warna%20klasik%20natural.jpg">
    <meta property="og:see_also" content="https://www.instagram.com/ag.batatempel/" />
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="place" />
    <meta property="og:title" content="{{ $title_meta }}" />
    <meta property="og:description" content="{{ $meta_description }}" />
    <meta property="og:image" content="https://ag-bata.com/image/produk_kami/title/bata%20tempel%20dengan%20motif%20derabut%20kelapa%20warna%20klasik%20natural.jpg" />
    <meta property="og:url" content="https://ag-bata.com">
    <meta property="place:location:latitude" content="-7.567743371839723" />
    <meta property="place:location:longitude" content="110.17121799219638" />
    <meta property="place:location:street-address" content="Rejomulyo 2, Sidoagung, Kec. Tempuran" />
    <meta property="place:location:locality" content="Kabupaten Magelang" />
    <meta property="place:location:region" content="Jawa Tengah" />
    <meta property="place:location:postal-code" content="56161" />
    <meta property="place:location:country" content="indonesia" />
    <meta property="og:locale" content="id_ID" />
    <meta property="og:site_name" content="AG Expo Bata Tempel" />
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Place",
          "name": "AG Expo Bata Tempel",
          "description": "{{ $meta_description }}",
          "image": "https://ag-bata.com/image/produk_kami/title/bata%20tempel%20dengan%20motif%20derabut%20kelapa%20warna%20klasik%20natural.jpg",
          "url": "https://ag-bata.com",
          "telephone": "+{{ $wa->pref_value }}",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Rejomulyo 2, Sidoagung, Kec. Tempuran",
            "addressLocality": "Kabupaten Magelang",
            "addressRegion": "Jawa Tengah",
            "postalCode": "56161",
            "addressCountry": "indonesia"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": -7.567743371839723,
            "longitude": 110.17121799219638
          },
          "hasMap": "https://www.google.com/maps?q=-7.567743371839723,110.17121799219638"
        }
        </script>

    <meta name="keywords" content="{{ $Prefence->pref_value }}">
    <meta name="description" content="{{ $meta_description }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta name="news_keywords" content="{{ $Prefence->pref_value }}">
    @vite('resources/css/app.css')
    {{-- <link href="{{ asset('dist/css/build.css') }}" rel="stylesheet"> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    {{-- aous --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- fancy --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <!-- Sertakan CountUp.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.min.js"></script>
</head>

<body>
    <header class="sticky top-0 z-50 bg-colorSealBrown text-[#FCFAEE] shadow-md font-poppins w-full">
        <div class="flex justify-between items-center py-3 px-10 md:px-20 lg:px-28">
            <a href="{{ route('home') }}" class="text-xl font-semibold">AG Bata</a>
            <div class="xl:hidden">
                <i class="fa fa-bars text-2xl cursor-pointer" id="bar-menu"></i>
            </div>
            <nav id="menu-list" class="hidden xl:flex items-center gap-8 font-light transition-all duration-300">
                <ul class="flex md:gap-3 lg:gap-8 items-center">
                    <li>
                        <a href="{{ route('home') }}" class="{{ $title == 'home' ? 'border-b-2 font-semibold' : '' }} hover:opacity-80">Home</a>
                    </li>
                    <li class="py-2 dropdown-menu relative group">
                        <span
                            class="flex items-center cursor-pointer font-poppins text-md {{ $title == 'Produk' ? 'border-b-2 font-semibold' : '' }}">Produk</span>
                        <ul
                            class="bg-colorZinnwal text-[#FCFAEE] rounded-md my-2 shadow-md z-50 hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                            @php
                                $rs_kategori = App\Models\bataag\Kategori::all();
                            @endphp
                            <li class="px-4 py-2 hover:bg-colorWood"><a
                                    href="{{ route('daftar-produk', ['slug' => 'semua-produk']) }}">Semua Produk</a>
                            </li>
                            @foreach ($rs_kategori as $kategori)
                                <li class="px-4 py-2 hover:bg-colorWood"><a
                                        href="{{ route('daftar-produk', ['slug' => $kategori->slug]) }}">{{ $kategori->kategori_name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li><a href="{{ route('cara-pesan') }}"
                            class="{{ $title == 'Cara Pesan' ? 'border-b-2 font-semibold' : '' }} hover:opacity-80">Cara
                            Pesan</a></li>
                    <li><a href="{{ route('tentang-kami') }}"
                            class="{{ $title == 'Tentang Kami' ? 'border-b-2 font-semibold' : '' }} hover:opacity-80">Tentang
                            Kami</a></li>
                    <li><a href="{{ route('galery-produk') }}"
                            class="{{ $title == 'Galery' ? 'border-b-2 font-semibold' : '' }} hover:opacity-80">Galery</a>
                    </li>
                    <li><a href="{{ route('artikel') }}"
                            class="{{ $title == 'Artikel' ? 'border-b-2 font-semibold' : '' }} hover:opacity-80">Artikel</a>
                    </li>
                </ul>
            </nav>
            <div class="relative hidden xl:block">
                <form action="{{ route('prosesPencarian') }}" method="POST">
                    @csrf
                    <input name="keyword"
                        class="pl-3 pr-10 py-2 text-colorZinnwal font-poppins rounded-md w-48"
                        type="text" placeholder="Pencarian">
                    <button type="submit"
                        class="absolute right-3 top-1/2 -translate-y-1/2">
                        <i class="fa fa-search text-colorZinnwal text-lg"></i>
                    </button>
                </form>
            </div>
        </div>
        <!-- Menu Mobile -->
        <div id="menu-mobile" class="hidden flex-col bg-colorSealBrown px-6 pb-4 border-t border-white text-base xl:hidden">
            <a href="{{ route('home') }}" class="py-2 hover:opacity-80">Home</a>
            <li class="py-2 dropdown-menu relative group list-none">
                <span
                    class="flex items-center cursor-pointer font-poppins text-md {{ $title == 'Produk' ? 'border-b-2 font-semibold' : '' }}">Produk</span>
                <ul
                    class="bg-colorZinnwal text-[#FCFAEE] rounded-md my-2 shadow-md z-50 hidden group-hover:block md:absolute w-[250px] overflow-hidden">
                    @php
                        $rs_kategori = App\Models\bataag\Kategori::all();
                    @endphp
                    <li class="px-4 py-2 hover:bg-colorWood"><a
                            href="{{ route('daftar-produk', ['slug' => 'semua-produk']) }}">Semua Produk</a>
                    </li>
                    @foreach ($rs_kategori as $kategori)
                        <li class="px-4 py-2 hover:bg-colorWood"><a
                                href="{{ route('daftar-produk', ['slug' => $kategori->slug]) }}">{{ $kategori->kategori_name }}</a>
                        </li>
                    @endforeach
                </ul>
            </li>
            <a href="{{ route('cara-pesan') }}" class="py-2 hover:opacity-80">Cara Pesan</a>
            <a href="{{ route('tentang-kami') }}" class="py-2 hover:opacity-80">Tentang Kami</a>
            <a href="{{ route('galery-produk') }}" class="py-2 hover:opacity-80">Galery</a>
            <a href="{{ route('artikel') }}" class="py-2 hover:opacity-80">Artikel</a>
            <div class="pt-3 border-t border-white mt-2">
                <form action="{{ route('prosesPencarian') }}" method="POST">
                    @csrf
                    <div class="relative">
                        <input name="keyword"
                            class="pl-3 pr-10 py-2 text-colorZinnwal font-poppins rounded-md w-full"
                            type="text" placeholder="Pencarian">
                        <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2">
                            <i class="fa fa-search text-colorZinnwal text-lg"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </header>
