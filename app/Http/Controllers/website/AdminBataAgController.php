<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\bataag\Galery;
use App\Models\bataag\Hero;
use App\Models\bataag\Kategori;
use App\Models\bataag\Preference;
use App\Models\bataag\Produk;
use App\Models\bataag\Produk_image;
use App\Models\bataag\Testimoni;
use App\Models\bataag\WhyChooseMe;
use Illuminate\Http\Request;
use App\Models\bataag\Aboutme;
use App\Models\bataag\Artikel;

class AdminBataAgController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function hero()
    {
        $data['title'] = 'Hero';
        $data['rs_data'] = Hero::paginate(5);
        // dd($data);
        return view('bata_ag.admin.hero.index', $data);
    }

    public function add_hero()
    {
        $data['title'] = 'Hero';
        // dd($data);
        return view('bata_ag.admin.hero.add', $data);
    }

    public function add_proses_hero(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required',
            'sub_title' => 'required',
        ]);
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('file');
        // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'image/hero';

        // upload file
        $st_file = $file->move($tujuan_upload, $file->getClientOriginalName());
        if ($st_file) {
            Hero::create([
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'image_path' => $tujuan_upload,
                'image_name' => $file->getClientOriginalName(),
            ]);
            return redirect()->route('addHero')->with('success', 'Data berhasil ditambah');
        } else {
            return redirect()->route('addHero')->with('error', 'Gagal update foto');
        }
    }

    public function edit_hero(string $slug)
    {
        $data['title'] = 'Hero';
        $data['detail'] = Hero::where('slug', $slug)->first();
        // dd($data);
        return view('bata_ag.admin.hero.edit', $data);
    }

    public function edit_proses_hero(Request $request)
    {
        $this->validate($request, [
            'id' => 'required',
            'title' => 'required',
            'sub_title' => 'required',
        ]);
        //
        $detail = Hero::find($request->id);
        $image_name = $request->image_name_old;
        // dd($detail);
        $tujuan_upload = 'image/hero';
        if ($request->hasFile('file')) {
            $this->validate($request, [
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            $file = $request->file('file');
            $file->move($tujuan_upload, $file->getClientOriginalName());
            $image_name = $file->getClientOriginalName();
        }
        //
        $detail->title = $request->title;
        $detail->sub_title = $request->sub_title;
        $detail->image_path = $tujuan_upload;
        $detail->image_name = $image_name;
        //
        if ($detail->save()) {
            return redirect()->route('editHero', [$detail->slug])->with('success', 'Data berhasil ditambah');
        } else {
            return redirect()->route('editHero', [$detail->slug])->with('error', 'Gagal update foto');
        }
    }

    public function delete_proses_hero(string $slug)
    {
        $data = Hero::where('slug', $slug)->first();
        if ($data->delete()) {
            return redirect()->route('heroSection', $slug)->with('success', 'Data berhasil dihapus');
        }
    }

    public function about_me()
    {
        $data['title'] = 'Tentang Kami';
        $data['detail'] = Aboutme::where('id', '=', '1')->first();
        // dd($data);
        return view('bata_ag.admin.about_me.index', $data);
    }

    // ABOUT ME
    public function update_about_me(Request $request)
    {
        $detail = Aboutme::where('id', $request->id)->first();
        if (empty($detail)) {
            return redirect()->route('tentangKami')->with('error', 'Data tidak ditemukan');
        }
        $request->validate([
            'id' => 'required',
            'description' => 'required',
        ]);
        //
        $tujuan_image_title = 'image/tentang_kami';
        $imageName_title = $request->image_name;
        //
        if ($request->hasFile('image')) {
            $this->validate($request, [
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            //
            $image_title = $request->file('image');
            $image_title->move($tujuan_image_title, $image_title->getClientOriginalName());
            $imageName_title = $image_title->getClientOriginalName();
        }
        // update
        $detail->description = $request->description;
        $detail->image_name = $imageName_title;
        $detail->image_path = $tujuan_image_title;
        if ($detail->save()) {
            return redirect()->route('tentangKami')->with('success', 'Data berhasil diupdate');
        } else {
            return redirect()->route('tentangKami')->with('error', 'Gagal update date');
        }
    }
    // END ABOUT ME

    // WHY CHOOSE ME
    public function kenapa_kami()
    {
        $data['title'] = 'Kenapa Harus Kami';
        $data['rs_data'] = WhyChooseMe::paginate(5);
        // dd($data);
        return view('bata_ag.admin.why_me.index', $data);
    }

    public function add_kenapa_kami()
    {
        $data['title'] = 'Kenapa Harus Kami';
        $data['rs_data'] = WhyChooseMe::paginate(5);
        // dd($data);
        return view('bata_ag.admin.why_me.add', $data);
    }

    public function add_proses_kenapa_kami(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required',
            'title' => 'required',
        ]);
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('file');
        // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'image/why_choode_me';

        // upload file
        $st_file = $file->move($tujuan_upload, $file->getClientOriginalName());
        if ($st_file) {
            WhyChooseMe::create([
                'title' => $request->title,
                'image_path' => $tujuan_upload,
                'image_name' => $file->getClientOriginalName(),
                'description' => $request->description,
                'role_id' => $request->role_id,
            ]);
            return redirect()->route('addKenapaHarusKami')->with('success', 'Data berhasil ditambah');
        } else {
            return redirect()->route('addKenapaHarusKami')->with('error', 'Gagal update foto');
        }

    }

    public function edit_kenapa_kami(string $id)
    {
        $data['title'] = 'Ubah Kenapa Harus Kami';
        $data['detail'] = WhyChooseMe::find($id);
        // dd($data);
        return view('bata_ag.admin.why_me.edit', $data);
    }

    public function edit_proses_kenapa_kami(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            // 'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id' => 'required',
            'image_name_old' => 'required',
            'description' => 'required',
            'title' => 'required',
        ]);
        $detail = WhyChooseMe::where('id', $request->id)->first();
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('file');
        // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'image/why_choode_me';
        if ($file) {
            $this->validate($request, [
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            // upload file
            $st_file = $file->move($tujuan_upload, $file->getClientOriginalName());
            $image_name = $file->getClientOriginalName();
        } else {
            $image_name = $request->image_name_old;
        }
        //
        $detail->title = $request->title;
        $detail->image_path = $tujuan_upload;
        $detail->image_name = $image_name;
        $detail->description = $request->description;
        if ($detail->save()) {
            return redirect()->route('editKenapaHarusKami', $request->id)->with('success', 'Data berhasil diupdate');
        } else {
            return redirect()->route('editKenapaHarusKami', $request->id)->with('error', 'Gagal update date');
        }
    }

    public function delete_kenapa_kami(string $id)
    {
        $data = WhyChooseMe::find($id);
        if ($data->delete()) {
            return redirect()->route('kenapaHarusKami')->with('success', 'Image berhasil dihapus');
        }
    }
    // END WHY CHOOSE ME

    // START KAREGORI
    public function kategori()
    {
        $data['title'] = 'Kategori';
        $data['rs_data'] = Kategori::paginate(5);
        // dd($data);
        return view('bata_ag.admin.kategori.index', $data);
    }

    public function add_kategori()
    {
        $data['title'] = 'Kategori';
        // dd($data);
        return view('bata_ag.admin.kategori.add', $data);
    }

    public function add_proses_kategori(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'kategori_name' => 'required',
        ]);
        // upload file
        Kategori::create([
            'kategori_name' => $request->kategori_name,
        ]);
        return redirect()->route('addkategoriProduk')->with('success', 'Data berhasil ditambah');
    }

    public function edit_kategori(string $id)
    {
        $data['title'] = 'Ubah Kategori';
        $data['detail'] = Kategori::find($id);
        // dd($data);
        return view('bata_ag.admin.kategori.edit', $data);
    }

    public function edit_proses_kategori(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            // 'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id' => 'required',
            'kategori_name' => 'required',
        ]);
        $detail = Kategori::where('id', $request->id)->first();
        //
        $detail->kategori_name = $request->kategori_name;
        if ($detail->save()) {
            return redirect()->route('editkategoriProduk', $request->id)->with('success', 'Data berhasil diupdate');
        } else {
            return redirect()->route('editkategoriProduk', $request->id)->with('error', 'Gagal update date');
        }
    }

    public function delete_proses_kategori(string $id)
    {
        $data = Kategori::find($id);
        if ($data->delete()) {
            return redirect()->route('kategoriProduk')->with('success', 'Data berhasil dihapus');
        }
    }
    // END KAREGORI

    public function produkKami()
    {
        $data['title'] = 'Produk';
        $data['rs_data'] = Produk::with('kategori')->paginate(5);
        // dd($data);
        return view('bata_ag.admin.produk.index', $data);
    }

    public function add_produk_kami()
    {
        $data['title'] = 'Produk Kami';
        $data['rs_kategori'] = Kategori::all();
        // dd($data);
        return view('bata_ag.admin.produk.add', $data);
    }

    public function add_proses_produk_kami(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'kategori_id' => 'required',
            'produk_name' => 'required',
            'produk_rating' => 'required',
            'produk_harga' => 'required',
            'produk_ukuran' => 'required',
            'file_title' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'file' => 'required',
            'file.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'produk_deskripsi' => 'required',
        ]);
        //
        $tujuan_image_title = 'image/produk_kami/title';
        if ($request->hasFile('file_title')) {
            $image_title = $request->file('file_title');
            $image_title->move($tujuan_image_title, $image_title->getClientOriginalName());
            $imageName_title = $image_title->getClientOriginalName();
        }
        // menyimpan data file yang diupload ke variabel $file
        $tujuan_upload = 'image/produk_kami';
        $file = $request->file('file');
        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $image) {
                // Unggah gambar ke folder `public/images`
                $image->move($tujuan_upload, $image->getClientOriginalName());
                $imageName[] = $image->getClientOriginalName(); // Simpan path ke dalam array
            }
        }
        // dd($imageName);

        // upload file
        if ($imageName) {
            Produk::create([
                'kategori_id' => $request->kategori_id,
                'produk_name' => $request->produk_name,
                'produk_rating' => $request->produk_rating,
                'produk_harga' => $request->produk_harga,
                'produk_ukuran' => $request->produk_ukuran,
                'image_path' => $tujuan_image_title,
                'produk_image' => $imageName_title,
                'produk_deskripsi' => $request->produk_deskripsi,
            ]);
            // last id
            $last_id = Produk::orderBy('id', 'desc')->first();
            foreach ($imageName as $key => $value) {
                Produk_image::create([
                    'produk_id' => $last_id->id,
                    'image_path' => $tujuan_upload,
                    'image_name' => $value,
                ]);
            }
            return redirect()->route('addProdukKami')->with('success', 'Data berhasil ditambah');
        } else {
            return redirect()->route('addProdukKami')->with('error', 'Gagal tambah foto');
        }

    }

    public function edit_produk_kami(string $slug)
    {
        $data['title'] = 'Ubah Produk Kami';
        $data['rs_kategori'] = Kategori::all();
        $detail = Produk::where('slug', $slug)->first();
        if (empty($detail)) {
            return redirect()->route('produkKami')->with('error', 'Data tidak ditemukan');
        }
        $data['detail'] = $detail;
        $data['rs_image'] = Produk_image::where('produk_id', $detail->id)->get();
        // dd($data);
        return view('bata_ag.admin.produk.edit', $data);
    }

    public function edit_proses_produk_kami(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required',
            'kategori_id' => 'required',
            'produk_name' => 'required',
            'produk_rating' => 'required',
            'produk_harga' => 'required',
            'produk_ukuran' => 'required',
            'produk_deskripsi' => 'required',
        ]);
        //
        $tujuan_image_title = 'image/produk_kami/title';
        $imageName_title = $request->produk_image_old;
        //
        if ($request->hasFile('file_title')) {
            $this->validate($request, [
                'file_title' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            //
            $image_title = $request->file('file_title');
            $image_title->move($tujuan_image_title, $image_title->getClientOriginalName());
            $imageName_title = $image_title->getClientOriginalName();
        }
        // menyimpan data file yang diupload ke variabel $file
        $tujuan_upload = 'image/produk_kami';
        $file = $request->file('file');
        if ($request->hasFile('file')) {
            $this->validate($request, [
                'file' => 'required',
                'file.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            foreach ($request->file('file') as $image) {
                // Unggah gambar ke folder `public/images`
                $image->move($tujuan_upload, $image->getClientOriginalName());
                $imageName[] = $image->getClientOriginalName(); // Simpan path ke dalam array
            }
            // insert
            foreach ($imageName as $key => $value) {
                Produk_image::create([
                    'produk_id' => $request->id,
                    'image_path' => $tujuan_upload,
                    'image_name' => $value,
                ]);
            }
        }
        //
        $detail = Produk::where('id', $request->id)->first();
        //
        $detail->kategori_id = $request->kategori_id;
        $detail->produk_name = $request->produk_name;
        $detail->produk_rating = $request->produk_rating;
        $detail->produk_harga = $request->produk_harga;
        $detail->produk_ukuran = $request->produk_ukuran;
        $detail->produk_image = $imageName_title;
        $detail->produk_deskripsi = $request->produk_deskripsi;
        if ($detail->save()) {
            return redirect()->route('editProdukKami', $detail->slug)->with('success', 'Data berhasil diupdate');
        } else {
            return redirect()->route('editProdukKami', $detail->slug)->with('error', 'Gagal update date');
        }
    }

    public function delete_image_proses_produk_kami(string $id)
    {
        $data = Produk_image::with('produk')->where('id', $id)->first();
        $slug = $data->produk->slug;
        // echo $slug;
        if ($data->delete()) {
            return redirect()->route('editProdukKami', $slug)->with('success', 'Image berhasil dihapus');
        }
    }

    public function delete_produk_kami(string $slug)
    {
        $data = Produk::where('slug', $slug)->first();
        // echo $slug;
        if ($data->delete()) {
            return redirect()->route('produkKami')->with('success', 'Image berhasil dihapus');
        }
    }

    public function counter()
    {

    }

    public function testimoni()
    {
        $data['title'] = 'Testimoni';
        $data['rs_data'] = Testimoni::paginate(5);
        // dd($data);
        return view('bata_ag.admin.testimoni.index', $data);
    }

    public function add_testimoni()
    {
        $data['title'] = 'Testimoni';
        // dd($data);
        return view('bata_ag.admin.testimoni.add', $data);
    }

    public function add_proses_testimoni(Request $request)
    {
        $this->validate($request, [
            'nama' => 'required',
            'alamat' => 'required',
            'testimoni' => 'required',
        ]);
        $st_produk = Testimoni::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'testimoni' => $request->testimoni,
        ]);
        if ($st_produk) {
            return redirect()->route('addTestimoni')->with('success', 'Data berhasil ditambah');
        } else {
            return redirect()->route('addTestimoni')->with('error', 'Data gagal ditambah');
        }
    }

    public function edit_testimoni(string $id)
    {
        $data['title'] = 'Testimoni';
        $data['detail'] = Testimoni::find($id);
        // dd($data);
        return view('bata_ag.admin.testimoni.edit', $data);
    }

    public function edit_proses_testimoni(Request $request)
    {
        $this->validate($request, [
            'id' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'testimoni' => 'required',
        ]);
        $detail = Testimoni::find($request->id);
        $detail->nama = $request->nama;
        $detail->alamat = $request->alamat;
        $detail->testimoni = $request->testimoni;
        if ($detail->save()) {
            return redirect()->route('editTestimoni', [$request->id])->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('editTestimoni', [$request->id])->with('error', 'Data gagal diubah');
        }
    }

    public function delete_proses_testimoni(string $id)
    {
        $detail = Testimoni::find($id);
        if ($detail->delete()) {
            return redirect()->route('testimoni')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->route('testimoni')->with('error', 'Data gagal dihapus');
        }
    }

    public function galery()
    {
        $data['title'] = 'Galery';
        $data['rs_galery'] = Galery::all();
        // dd($data);
        return view('bata_ag.admin.galery.index', $data);
    }

    public function add_proses_galery(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'file' => 'required',
            'file.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        // menyimpan data file yang diupload ke variabel $file
        $tujuan_upload = 'image/galery';
        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $image) {
                // Unggah gambar ke folder `public/images`
                $image->move($tujuan_upload, $image->getClientOriginalName());
                $imageName[] = $image->getClientOriginalName(); // Simpan path ke dalam array
            }
        }
        // upload file
        if ($imageName) {
            foreach ($imageName as $key => $value) {
                Galery::create([
                    'deskripsi' => $request->deskripsi,
                    'image_path' => $tujuan_upload,
                    'image_name' => $value,
                ]);
            }
            return redirect()->route('galery')->with('success', 'Image berhasil ditambah');
        } else {
            return redirect()->route('galery')->with('error', 'Gagal tambah image');
        }

    }

    public function delete_proses_galery(string $id)
    {
        $detail = Galery::find($id);
        if ($detail->delete()) {
            return redirect()->route('galery')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->route('galery')->with('error', 'Data gagal dihapus');
        }
    }

    public function preference()
    {
        $data['title'] = 'Preference';
        $data['rs_pref'] = Preference::all();
        // dd($data);
        return view('bata_ag.admin.preference.index', $data);
    }

    public function edit_preference(Request $request)
    {
        $detail = Preference::findOrFail($request->id);
        return response()->json([
            'success' => true,
            'message' => 'Oke..',
            'data' => $detail
        ]);
    }

    public function edit_proses_preference(Request $request)
    {
        $this->validate($request, [
            'id' => 'required',
            'pref_name' => 'required',
        ]);
        $detail = Preference::findOrFail($request->id);
        $detail->pref_value = $request->pref_value;
        if ($detail->save()) {
            return redirect()->route('preference')->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('preference')->with('error', 'Data gagal diubah');
        }
    }

    public function artikel()
    {
        $data['title'] = 'Artikel';
        $data['rs_data'] = Artikel::paginate(50);
        // dd($data);
        return view('bata_ag.admin.artikel.index', $data);
    }

    public function add_artikel()
    {
        $data['title'] = 'Tambah Artikel';
        // dd($data);
        return view('bata_ag.admin.artikel.add', $data);
    }

    public function add_process_artikel(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'artikel_title' => 'required',
            'artikel_desc' => 'required',
            'artikel_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'artikel_date' => 'required',
            'artikel_time' => 'required',
        ]);
        //
        $tujuan_image = 'image/artikel';
        $nama_file = '';
        if ($request->hasFile('artikel_image')) {
            //
            $artikel_image = $request->file('artikel_image');
            $artikel_title = str_replace(' ', '_', $request->artikel_title);
            $extension2 = $artikel_image->extension();
            $nama_file = $artikel_title . '.' . $extension2;
            // dd($nama_file);
            $artikel_image->move($tujuan_image, $nama_file);
        }
        $status = Artikel::create([
            'artikel_title' => $request->artikel_title,
            'artikel_desc' => $request->artikel_desc,
            'artikel_views' => '1',
            'artikel_date' => $request->artikel_date . " " . $request->artikel_time,
            'artikel_path' => $tujuan_image,
            'artikel_name' => $nama_file,
        ]);
        if ($status) {
            return redirect()->route('addDataArtikel')->with('success', 'Data berhasil ditambah');
        } else {
            return redirect()->route('addDataArtikel')->with('error', 'Data gagal ditambah');
        }
    }

    public function edit_artikel(String $slug)
    {
        $data['title'] = 'Ubah Artikel';
        $detail = Artikel::where('artikel_slug', $slug)->first();
        if (empty($detail)) {
            return redirect()->route('dataArtikel')->with('error', 'Data tidak ditemukan');
        }
        $tanggal = date('Y-m-d', strtotime($detail->artikel_date));
        $time = date('H:m', strtotime($detail->artikel_date));
        $detail->artikel_date = $tanggal;
        $detail->artikel_time = $time;
        // dd($detail);
        $data['detail'] = $detail;
        return view('bata_ag.admin.artikel.edit', $data);
    }

    public function edit_process_artikel(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required',
            'artikel_title' => 'required',
            'artikel_desc' => 'required',
            'artikel_date' => 'required',
            'artikel_time' => 'required',
        ]);
        $tujuan_image = 'image/artikel';
        $detail = Artikel::find($request->id);
        $nama_file = $detail->artikel_name;
        if ($request->hasFile('artikel_image')) {
            $artikel_title = str_replace(' ', '_', $request->artikel_title);
            $this->validate($request, [
                'artikel_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            $artikel_image = $request->file('artikel_image');
            $extension2 = $artikel_image->extension();
            $nama_file = $artikel_title . '.' . $extension2;
            // dd($nama_file);
            $artikel_image->move($tujuan_image, $nama_file);
        }
        // update
        $detail->artikel_title = $request->artikel_title;
        $detail->artikel_desc = $request->artikel_desc;
        $detail->artikel_date = $request->artikel_date . " " . $request->artikel_time;
        $detail->artikel_path = $tujuan_image;
        $detail->artikel_name = $nama_file;
        if ($detail->update()) {
            return redirect()->route('editDataArtikel', $detail->artikel_slug)->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('editDataArtikel', $detail->artikel_slug)->with('error', 'Data gagal diubah');
        }
    }

    public function delete_process_artikel(string $slug)
    {
        $detail = Artikel::where('artikel_slug', $slug)->first();
        if (empty($detail)) {
            return redirect()->route('dataArtikel')->with('error', 'Data tidak ditemukan');
        }
        if ($detail->delete()) {
            return redirect()->route('dataArtikel')->with('success', 'Data berhasil dihapus');
        }
    }
    
    

}
