<?php

use App\Http\Controllers\LoginController;
use App\Models\bataag\Produk;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\menu\headingAppController;
use App\Http\Controllers\menu\menuController;
use App\Http\Controllers\menu\rolePenggunaController;
use App\Http\Controllers\menu\roleMenuController;
use App\Http\Controllers\website\BataAgController;
use App\Http\Controllers\website\AdminBataAgController;
use App\Models\bataag\Artikel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/sitemap', function () {
    $sitemap = Sitemap::create()
        ->add(Url::create('/')
            ->setPriority(1.0)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
        ->add(Url::create('/daftar-produk/semua-produk')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/daftar-produk/bata-tempel')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/cara-pesan')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/tentang-kami')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/galery-produk')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/artikel')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));


    // Tambahkan halaman dinamis dari database
    $produks = Produk::all();
    foreach ($produks as $produk) {
        $sitemap->add(
            Url::create("/detail-produk/{$produk->slug}")
                ->setLastModificationDate($produk->updated_at)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.7)
        );
    }

    $artikels = Artikel::all();
    foreach ($artikels as $artikel) {
        $sitemap->add(
            Url::create("/artikel-detail/{$artikel->artikel_slug}")
                ->setLastModificationDate($artikel->updated_at)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.7)
        );
    }

    $sitemap->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap berhasil dibuat!';
});

// Route::get('/clear-cache', function () {
//     $exitCode = Artisan::call('cache:clear');
//     $exitCode = Artisan::call('config:cache');
//     return 'DONE'; //Return anything
// });
// website
Route::get('/', [BataAgController::class, 'index'])->name('home');
Route::get('/detail-produk/{slug}', [BataAgController::class, 'show'])->name('detail-produk');
Route::get('/daftar-produk/{slug}', [BataAgController::class, 'list'])->name('daftar-produk');
Route::get('/cara-pesan', [BataAgController::class, 'order'])->name('cara-pesan');
Route::get('/galery-produk', [BataAgController::class, 'galery'])->name('galery-produk');
Route::get('/tentang-kami', [BataAgController::class, 'about'])->name('tentang-kami');
Route::post('/proses-pencarian', [BataAgController::class, 'pencarian'])->name('prosesPencarian');
Route::get('/artikel', [BataAgController::class, 'artikel'])->name('artikel');
Route::get('/artikel-detail/{slug}', [BataAgController::class, 'artikel_detail'])->name('detail-artikel');

// login
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login-process', [LoginController::class, 'loginProcess'])->name('login-process');
});

Route::middleware(['auth'])->group(function () {
    // dahsboard
    Route::middleware(['hasRole.page:dashboard'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
    // logout
    Route::get('/log-out', [LoginController::class, 'logOut'])->name('logOut');
    // heading
    Route::middleware(['hasRole.page:headingApp'])->group(function () {
        Route::get('/heading-aplikasi', [headingAppController::class, 'index'])->name('headingApp');
        Route::get('/add-heading-aplikasi', [headingAppController::class, 'create'])->name('tambahHeadingApp');
        Route::post('/process-add-heading-aplikasi', [headingAppController::class, 'store'])->name('aksiTambahHeadingApp');
        Route::get('/update-heading-aplikasi/{app_heading_id}', [headingAppController::class, 'edit'])->name('updateHeadingApp');
        Route::post('/aksi-update-heading-aplikasi/{app_heading_id}', [headingAppController::class, 'update'])->name('aksiUpdateHeadingApp');
        Route::get('/process-delete-heading-aplikasi/{app_heading_id}', [headingAppController::class, 'destroy'])->name('deleteHeadingApp');
    });
    // menu
    Route::middleware(['hasRole.page:menuApp'])->group(function () {
        Route::get('/menu-aplikasi', [menuController::class, 'index'])->name('menuApp');
        Route::get('/add-menu-aplikasi', [menuController::class, 'create'])->name('tambahMenuApp');
        Route::post('/process-add-menu-aplikasi', [menuController::class, 'store'])->name('aksiTambahMenuApp');
        Route::get('/update-menu-aplikasi/{menu_id}', [menuController::class, 'edit'])->name('updateMenuApp');
        Route::post('/aksi-update-menu-aplikasi/{menu_id}', [menuController::class, 'update'])->name('aksiUpdateMenuApp');
        Route::get('/process-delete-menu-aplikasi/{menu_id}', [menuController::class, 'destroy'])->name('deleteMenuApp');
    });
    // role
    Route::middleware(['hasRole.page:rolePengguna'])->group(function () {
        Route::get('/role-pengguna', [rolePenggunaController::class, 'index'])->name('rolePengguna');
        Route::get('/add-role-pengguna', [rolePenggunaController::class, 'create'])->name('tambahRolePengguna');
        Route::post('/process-add-role-pengguna', [rolePenggunaController::class, 'store'])->name('aksiTambahRolePengguna');
        Route::get('/update-role-pengguna/{role_id}', [rolePenggunaController::class, 'edit'])->name('updateRolePengguna');
        Route::post('/aksi-update-role-pengguna/{role_id}', [rolePenggunaController::class, 'update'])->name('aksiUpdateRolePengguna');
    });
    // menu
    Route::middleware(['hasRole.page:roleMenu'])->group(function () {
        Route::get('/role-menu', [roleMenuController::class, 'index'])->name('roleMenu');
        Route::get('/list-data-role-menu/{role_id}', [roleMenuController::class, 'listDataRoleMenu'])->name('listDataRoleMenu');
        Route::post('/add-role-menu', [roleMenuController::class, 'tambahRoleMenu'])->name('tambahRoleMenu');
    });
    // User
    Route::middleware(['hasRole.page:dataUser'])->group(function () {
        Route::get('/data-user', [UserController::class, 'index'])->name('dataUser');
        Route::get('/add-data-user', [UserController::class, 'create'])->name('tambahUser');
        Route::post('/process-add-data-user', [UserController::class, 'store'])->name('aksiTambahUser');
        Route::get('/update-data-user/{user_id}', [UserController::class, 'edit'])->name('UpdateUser');
        Route::post('/process-update-data-user/{user_id}', [UserController::class, 'update'])->name('aksiUpdateUser');
        Route::get('/process-delete-data-user/{user_id}', [UserController::class, 'destroy'])->name('deleteUser');
    });

    /* YOUR ROUTE APLICATION */
    Route::middleware(['hasRole.page:heroSection'])->group(function () {
        Route::get('/data-hero-section', [AdminBataAgController::class, 'hero'])->name('heroSection');
        Route::get('/add-hero', [AdminBataAgController::class, 'add_hero'])->name('addHero');
        Route::post('/add-proses-hero', [AdminBataAgController::class, 'add_proses_hero'])->name('addProsesHero');
        Route::get('/edit-hero/{id}', [AdminBataAgController::class, 'edit_hero'])->name('editHero');
        Route::post('/edit-proses-hero', [AdminBataAgController::class, 'edit_proses_hero'])->name('editProsesHero');
        Route::get('/delete-proses-hero/{slug}', [AdminBataAgController::class, 'delete_proses_hero'])->name('deleteProsesHero');


    });
    Route::middleware(['hasRole.page:tentangKami'])->group(function () {
        Route::get('/index-tentang-kami', [AdminBataAgController::class, 'about_me'])->name('tentangKami');
        Route::post('/update-tentang-kami', [AdminBataAgController::class, 'update_about_me'])->name('aksiUpdateAboutme');

    });
    Route::middleware(['hasRole.page:kenapaHarusKami'])->prefix('bata-ag')->group(function () {
        Route::get('/index-kenapa-harus-kami', [AdminBataAgController::class, 'kenapa_kami'])->name('kenapaHarusKami');
        Route::get('/add-kenapa-harus-kami', [AdminBataAgController::class, 'add_kenapa_kami'])->name('addKenapaHarusKami');
        Route::post('/add-proses-kenapa-harus-kami', [AdminBataAgController::class, 'add_proses_kenapa_kami'])->name('addProsesKenapaHarusKami');
        Route::get('/edit-kenapa-harus-kami/{id}', [AdminBataAgController::class, 'edit_kenapa_kami'])->name('editKenapaHarusKami');
        Route::post('/edit-proses-kenapa-harus-kami', [AdminBataAgController::class, 'edit_proses_kenapa_kami'])->name('editProsesKenapaHarusKami');
        Route::get('/delete-kenapa-harus-kami/{id}', [AdminBataAgController::class, 'delete_kenapa_kami'])->name('deleteKenapaHarusKami');
    });
    //
    Route::middleware(['hasRole.page:kategoriProduk'])->prefix('bata-ag')->group(function () {
        Route::get('/index-kategori', [AdminBataAgController::class, 'kategori'])->name('kategoriProduk');
        Route::get('/add-kategori', [AdminBataAgController::class, 'add_kategori'])->name('addkategoriProduk');
        Route::post('/add-proses-kategori', [AdminBataAgController::class, 'add_proses_kategori'])->name('addProseskategoriProduk');
        Route::get('/edit-kategori/{id}', [AdminBataAgController::class, 'edit_kategori'])->name('editkategoriProduk');
        Route::post('/edit-proses-kategori', [AdminBataAgController::class, 'edit_proses_kategori'])->name('editProseskategoriProduk');
        Route::get('/delete-proses-kategori/{id}', [AdminBataAgController::class, 'delete_proses_kategori'])->name('deleteProsesKategori');
    });

    //
    Route::middleware(['hasRole.page:produkKami'])->prefix('bata-ag')->group(function () {
        Route::get('/data-produk-kami', [AdminBataAgController::class, 'produkKami'])->name('produkKami');
        Route::get('/add-produk-kami', [AdminBataAgController::class, 'add_produk_kami'])->name('addProdukKami');
        Route::post('/add-proses-produk-kami', [AdminBataAgController::class, 'add_proses_produk_kami'])->name('addProsesProdukKami');
        Route::get('/edit-produk-kami/{slug}', [AdminBataAgController::class, 'edit_produk_kami'])->name('editProdukKami');
        Route::post('/edit-proses-produk-kami', [AdminBataAgController::class, 'edit_proses_produk_kami'])->name('editProsesProdukKami');
        Route::get('/delete-image-proses-produk-kami/{id}', [AdminBataAgController::class, 'delete_image_proses_produk_kami'])->name('hapusImage');
        Route::get('/delete-produk-kami/{slug}', [AdminBataAgController::class, 'delete_produk_kami'])->name('deleteProdukKami');


    });
    Route::middleware(['hasRole.page:counter'])->group(function () {
        Route::get('/data-counter', [AdminBataAgController::class, 'counter'])->name('counter');

    });
    Route::middleware(['hasRole.page:testimoni'])->group(function () {
        Route::get('/data-testimoni', [AdminBataAgController::class, 'testimoni'])->name('testimoni');
        Route::get('/add-testimoni', [AdminBataAgController::class, 'add_testimoni'])->name('addTestimoni');
        Route::post('/add-proses-testimoni', [AdminBataAgController::class, 'add_proses_testimoni'])->name('addProsesTestimoni');
        Route::get('/edit-testimoni/{id}', [AdminBataAgController::class, 'edit_testimoni'])->name('editTestimoni');
        Route::post('/edit-proses-testimoni', [AdminBataAgController::class, 'edit_proses_testimoni'])->name('editProsesTestimoni');
        Route::get('/delete-proses-testimoni/{id}', [AdminBataAgController::class, 'delete_proses_testimoni'])->name('deleteProsesTestimoni');
    });
    // galery
    Route::middleware(['hasRole.page:galery'])->group(function () {
        Route::get('/data-galery', [AdminBataAgController::class, 'galery'])->name('galery');
        Route::post('/add-proses-galery', [AdminBataAgController::class, 'add_proses_galery'])->name('addProsesGalery');
        Route::get('/delete-proses-galery/{id}', [AdminBataAgController::class, 'delete_proses_galery'])->name('deleteGalery');

    });
    //
    Route::middleware(['hasRole.page:preference'])->group(function () {
        Route::get('/data-preference', [AdminBataAgController::class, 'preference'])->name('preference');
        Route::post('/edit-preference', [AdminBataAgController::class, 'edit_preference'])->name('editPref');
        Route::post('/edit-proses-preference', [AdminBataAgController::class, 'edit_proses_preference'])->name('editProsesGalery');
    });
    // artikel
    Route::middleware(['hasRole.page:dataArtikel'])->group(function () {
        Route::get('/data-artikel', [AdminBataAgController::class, 'artikel'])->name('dataArtikel');
        Route::get('/add-data-artikel', [AdminBataAgController::class, 'add_artikel'])->name('addDataArtikel');
        Route::post('/add-process-data-artikel', [AdminBataAgController::class, 'add_process_artikel'])->name('addProcessDataArtikel');
        Route::get('/edit-data-artikel/{slug}', [AdminBataAgController::class, 'edit_artikel'])->name('editDataArtikel');
        Route::post('/edit-process-data-artikel', [AdminBataAgController::class, 'edit_process_artikel'])->name('editProcessDataArtikel');
        Route::get('/delete-process-data-artikel/{slug}', [AdminBataAgController::class, 'delete_process_artikel'])->name('deleteProcessDataArtikel');
    });
    /* END YOUR ROUTE APLICATION */
});


