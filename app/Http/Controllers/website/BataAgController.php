<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\bataag\Aboutme;
use App\Models\bataag\Artikel;
use App\Models\bataag\Galery;
use App\Models\bataag\Hero;
use App\Models\bataag\Kategori;
use App\Models\bataag\Preference;
use App\Models\bataag\Produk;
use App\Models\bataag\Produk_image;
use App\Models\bataag\Testimoni;
use App\Models\bataag\WhyChooseMe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpParser\Node\Expr\Cast\String_;

class BataAgController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['title'] = 'home';
        $data['title_meta'] = 'Jual Bata Tempel Terakota & Bata Merah Tempel Murah di Magelang | AG Expo';
        $data['meta_description'] = 'Pusat Jual Bata Tempel & Bata Merah Terakota berkualitas premium di Magelang. Solusi praktis dekorasi dinding interior & eksterior. Cek ulasan dan harga terbaik dari AG Expo sekarang!';
        // about mu
        $data['about_me'] = Aboutme::where('id', '1')->first();
        // why choose me
        $data['rs_why'] = WhyChooseMe::all();
        // produk kami
        $data['rs_produk'] = Produk::all();
        // testimoni
        $data['rs_testi'] = Testimoni::all();
        // galery
        $data['rs_galery'] = Galery::all();
        // pref
        $data['youtube'] = Preference::where('id', '=', '6')->first();
        // hero
        $data['rs_hero'] = Hero::all();
        //
        return view('bata_ag.website.index', $data);
    }

    public function pencarian(Request $request)
    {
        $data['rs_produk'] = Produk::where('produk_name', 'LIKE', '%' . $request->keyword . '%')->get();
        $data['title'] = 'Produk';
        $data['title_meta'] = 'Hasil Pencarian untuk "'.$request->keyword.'" | AG Expo Bata Tempel';
        $data['meta_description'] = 'Hasil pencarian di situs AG Expo Bata Tempel. Silakan gunakan tautan di bawah ini untuk menuju halaman produk atau artikel yang relevan.';
        return view('bata_ag.website.daftar_produk', $data);
    }

    public function show(string $slug)
    {
        $data['title'] = 'Produk';
        $detail = Produk::with('kategori')->where('slug', $slug)->first();
        if (empty($detail)) {
            return abort(404);
        }
        $title_meta = 'Harga '.$detail->produk_name.' ['.$detail->produk_ukuran.'] | Jual Bata Tempel di Magelang - AG Expo';
        $data['title_meta'] = $title_meta;
        // 
        $meta_description = 'Cek harga '.$detail->produk_name.' ['.$detail->produk_ukuran.'] terbaru dari AG Expo. Bata terakota premium, cocok untuk dekorasi dinding ekspos interior. Kirim ke seluruh Magelang & Jawa Tengah. Beli sekarang!';
        $data['meta_description'] = $meta_description;
        $data['detail'] = $detail;
        $data['rs_img'] = Produk_image::where('produk_id', '=', $detail->id)->get();
        // produk lainnya
        $data['rs_lain'] = Produk::where('id', '<>', $detail->id)->limit(8)->get();
        // dd($data);
        return view('bata_ag.website.detail_produk', $data);
    }

    public function list(string $slug)
    {
        $kategori = Kategori::where('slug', $slug)->first();
        if (empty($kategori)) {
            $data['rs_produk'] = Produk::all();
        } else {
            $data['rs_produk'] = Produk::where('kategori_id', $kategori->id)->get();
        }
        $data['title'] = 'Produk';
        $data['title_meta'] = 'Katalog Lengkap Semua Produk Bata Tempel | Magelang - AG Expo';
        $data['meta_description'] = 'Temukan katalog lengkap Bata Tempel Terracotta, Bata AT, Bata Press, dan Bata Expose. Tersedia berbagai jenis & harga bata merah terbaik langsung dari pengrajin di Magelang.';
        $data['kategori'] = $kategori;

        return view('bata_ag.website.daftar_produk', $data);
    }

    public function order()
    {
        $data['title'] = 'Cara Pesan';
        $data['title_meta'] = 'Cara Pesan & Beli Bata Tempel di AG Expo | Mudah, Cepat & Aman';
        $data['meta_description'] = 'Ikuti panduan langkah demi langkah cara pesan produk Bata Tempel & Bata Merah dari AG Expo. Proses mudah, layanan chat WA cepat, dan pengiriman aman ke seluruh wilayah Magelang.';
        $data['pref'] = Preference::where('pref_name', 'cara_pesan')->first();
        $data['whatsapp'] = Preference::where('pref_name', 'whatsapp')->first();
        // dd($data);
        return view('bata_ag.website.pesan_produk', $data);
    }

    public function galery()
    {
        $data['title'] = 'Galery';
        $data['title_meta'] = 'Galeri Foto & Inspirasi Desain Bata Tempel Dinding | Portofolio Proyek AG Expo';
        $data['meta_description'] = 'Lihat galeri dan portofolio proyek pemasangan Bata Tempel dan Bata Merah AG Expo di Magelang & sekitarnya. Temukan ide dan inspirasi dekorasi dinding ekspos rumah Anda!';
        // galery
        $data['rs_galery'] = Galery::all();
        return view('bata_ag.website.galery_produk', $data);
    }

    public function about()
    {
        $data['title'] = 'Tentang Kami';
        $data['title_meta'] = 'Tentang AG Expo Bata Tempel: Pengrajin Bata Terpercaya dari Magelang';
        $data['meta_description'] = 'Ketahui lebih lanjut tentang AG Expo, pengrajin bata tempel terakota dan bata merah lokal di Tempuran, Magelang. Berpengalaman menyediakan produk berkualitas premium untuk proyek Anda.';
        // about mu
        $data['about_me'] = Aboutme::where('id', '1')->first();
        // pref
        $data['youtube'] = Preference::where('id', '=', '6')->first();
        //
        return view('bata_ag.website.about', $data);
    }

    public function artikel()
    {
        $data['title'] = 'Artikel';
        $data['title_meta'] = 'Blog AG Expo: Artikel Tips Pemasangan & Desain Bata Tempel Terakota';
        $data['meta_description'] = 'Temukan kumpulan artikel, panduan, dan tips terbaru dari AG Expo. Pelajari cara pemasangan bata tempel yang benar, ide desain interior, hingga perawatan bata merah ekspos.';
        $data['rs_data'] = Artikel::orderBy('artikel_date', 'desc')->paginate(9);
        return view('bata_ag.website.artikel', $data);
    }

    public function artikel_detail(String $slug)
    {
        $data['title'] = 'Artikel';
        $detail = Artikel::where('artikel_slug', $slug)->first();
        // dd($detail);
        $title_meta = $detail->artikel_title . '| Tips & Panduan Bata Tempel - AG Expo';
        $data['title_meta'] = $title_meta; 
        $metaDescription = Str::limit($detail->artikel_title, 150, '...');
        $data['meta_description'] = $metaDescription . '. Baca selengkapnya tips, inspirasi, dan bukti pengiriman dari pengrajin bata di Magelang.';
        $views = (intval($detail->artikel_views) + 1);
        $detail->artikel_views = $views;
        $detail->save();
        $data['detail'] = $detail;
        $data['rs_lain'] = Artikel::where('id', '<>', $detail->id)->orderBy('artikel_date', 'desc')->limit(5)->get();
        // dd($data['rs_lain']);
        return view('bata_ag.website.artikel_detail', $data);
    }    

}
