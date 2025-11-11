<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', [App\Http\Controllers\DepanController::class, 'index'])->name('index');
Route::get('/', [App\Http\Controllers\DepanController::class, 'depans'])->name('depans');
Route::get('/lowongan', [App\Http\Controllers\DepanController::class, 'lowongan'])->name('lowongan');
Route::post('/lowongan/filterlowongan', [App\Http\Controllers\DepanController::class, 'filterlowongan'])->name('filterlowongan');
Route::get('/lowongan/detaillowongan/{kode}', [App\Http\Controllers\DepanController::class, 'detaillowongan'])->name('detaillowongan');
Route::get('/landing', function () {
    return view('welcome');
});
Route::get('/loker', function () {
    return view('cara');
});
Route::get('/masuk', function () {
    return view('masuk');
});
Route::get('/daftar', function () {
    return view('daftar');
});
// Route::get('/company', function () {
//     return view('company');
// });
Route::get('/reset', function () {
    return view('reset');
});
Route::get('/faq', function () {
    return view('bayar');
});
// Route::get('/registrasi', [App\Http\Controllers\RegistrasiController::class, 'index'])->name('registrasi');

// Auth::routes();
Auth::routes(['verify' => true]);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/pendaftar', [App\Http\Controllers\HomeController::class, 'daftar'])->name('home');
Route::get('/perusahaan', [App\Http\Controllers\HomeController::class, 'perusahaan'])->name('home');
// Route::get('/lowongan', [App\Http\Controllers\HomeController::class, 'lowongan'])->name('home');
Route::get('/profiluser', [App\Http\Controllers\HomeController::class, 'user'])->name('home');
Route::get('/profile', [App\Http\Controllers\HomeController::class, 'user'])->name('home');
//Admin
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin');
Route::get('/admin/pendaftar', [App\Http\Controllers\AdminController::class, 'daftar'])->name('admin');
Route::get('/admin/perusahaan', [App\Http\Controllers\AdminController::class, 'perusahaan'])->name('admin');
Route::get('/admin/lowongan', [App\Http\Controllers\AdminController::class, 'lowongan'])->name('admin');
Route::get('/admin/profil', [App\Http\Controllers\AdminController::class, 'user'])->name('admin');
Route::get('/admin/manajemen', [App\Http\Controllers\AdminController::class, 'manajemen'])->name('admin');
Route::get('/admin/add_akun', [App\Http\Controllers\AdminController::class, 'add_akun'])->name('admin');
Route::post('/admin/saveakun','App\Http\Controllers\AdminController@saveakun');
Route::get('/admin/pendaftar/detail/{kode_transaksi}', [App\Http\Controllers\AdminController::class, 'detail_pendaftar'])->name('detail_pendaftar');
Route::get('/admin/pendaftar/edit_password/{kode_transaksi}', [App\Http\Controllers\AdminController::class, 'edit_password'])->name('update_password_user');
Route::get('/admin/perusahaan/detail/{kode_transaksi}', [App\Http\Controllers\AdminController::class, 'detail_perusahaan'])->name('detail_perusahaan');
Route::get('/admin/lowongan/detail/{kode}', [App\Http\Controllers\AdminController::class, 'detail_lowongan'])->name('detail_lowongan');
Route::get('/admin/detail_lowongan/{kode}', [App\Http\Controllers\AdminController::class, 'det_lowongan'])->name('det_lowongan');
Route::post('/update_password_user', [App\Http\Controllers\AdminController::class, 'update_password_user'])->name('update_password_user');
Route::get('/admin/edit_password/update_password_user','App\Http\Controllers\AdminController@update_password_user');
Route::get('/admin/lowongan/datasemua/', [App\Http\Controllers\AdminController::class, 'data_semua'])->name('data_semua');
Route::get('/admin/hapus_akun/{kode_transaksi}', [App\Http\Controllers\AdminController::class, 'hapus_akun'])->name('hapus_akun');
Route::post('/admin/update_password','App\Http\Controllers\AdminController@update_password');
Route::post('/admin/update-profil', [App\Http\Controllers\AdminController::class,'update_profil']);
//Kirim Email
Route::get('/admin/daftar_kirim', [App\Http\Controllers\AdminController::class, 'daftar_kirim'])->name('daftar_kirim');
Route::post('admin/pesan', [App\Http\Controllers\AdminController::class, 'pesan'])->name('admin/pesan');
Route::get('/admin/hapus_pesan/{kode_transaksi}', [App\Http\Controllers\AdminController::class, 'hapus_pesan'])->name('hapus_pesan');
Route::get('admin/kirim-email/{kode_transaksi}', [App\Http\Controllers\AdminController::class, 'kirim_email']);
//Laporan
Route::get('/admin/laporan', [App\Http\Controllers\AdminController::class, 'laporan'])->name('admin');
Route::get('/admin/laporan_user', [App\Http\Controllers\AdminController::class, 'laporan_user'])->name('admin');
Route::get('/admin/laporan_lowongan', [App\Http\Controllers\AdminController::class, 'laporan_lowongan'])->name('admin');
Route::get('/admin/laporan_pendaftar', [App\Http\Controllers\AdminController::class, 'laporan_pendaftar'])->name('admin');

// cetak laporan
Route::get('/admin/cetak_laporan_perusahaan_pdf', [App\Http\Controllers\AdminController::class, 'cetak_pdf_perusahaan'])->name('admin');
Route::get('/admin/cetak_laporan_user_pdf', [App\Http\Controllers\AdminController::class, 'cetak_pdf_user'])->name('admin');
Route::get('/admin/cetak_laporan_lowongan_pdf', [App\Http\Controllers\AdminController::class, 'cetak_pdf_lowongan'])->name('admin');
Route::get('/admin/cetak_laporan_pendaftar_pdf', [App\Http\Controllers\AdminController::class, 'cetak_pdf_pendaftar'])->name('admin');

//User
Route::get('/user', [App\Http\Controllers\UserController::class, 'index'])->name('user');
Route::get('/user/pendaftar', [App\Http\Controllers\UserController::class, 'daftar'])->name('pendaftar');
Route::get('/user/pendaftar/edit/{kode_transaksi}', [App\Http\Controllers\UserController::class, 'edit_pendaftar'])->name('edit_pendaftar');
Route::get('/user/perusahaan', [App\Http\Controllers\UserController::class, 'perusahaan'])->name('perusahaan');
Route::get('/user/lowongan', [App\Http\Controllers\UserController::class, 'lowongan'])->name('lowongan');
Route::get('/user/profil', [App\Http\Controllers\UserController::class, 'user'])->name('profil');
Route::get('/user/pendaftar/detail/{kode_transaksi}', [App\Http\Controllers\UserController::class, 'detail_pendaftar'])->name('detail_pendaftar');
Route::post('/pendaftaran', [App\Http\Controllers\UserController::class, 'pendaftaran'])->name('pendaftaran');
Route::get('/city', [App\Http\Controllers\UserController::class, 'store'])->name('city.store');
Route::get('/district', [App\Http\Controllers\UserController::class, 'kec'])->name('district.kec');
Route::get('/village', [App\Http\Controllers\UserController::class, 'desa'])->name('village.desa');
Route::post('/user/update_password','App\Http\Controllers\UserController@update_password');
Route::post('/updatependaftar','App\Http\Controllers\UserController@update_pendaftar');
Route::get('/user/perusahaan/detail/{kode_transaksi}', [App\Http\Controllers\UserController::class, 'detail_perusahaan'])->name('detail_perusahaan');
Route::get('/user/lowongan/detail_lowongan/{kode}', [App\Http\Controllers\UserController::class, 'detail_lowongan'])->name('detail_lowongan');
Route::get('/user/lowongan/apply/{kode}', [App\Http\Controllers\UserController::class, 'apply'])->name('apply');
Route::get('/user/pendaftar/kartukuning', [App\Http\Controllers\UserController::class, 'kartukuning'])->name('kartukuning');
Route::post('/user/pendaftar/upload/kartukuning', [App\Http\Controllers\UserController::class, 'savekartu'])->name('savekartu');

//perusahaan
Route::get('/company', [App\Http\Controllers\CompanyController::class, 'index'])->name('company');
Route::get('/company/pendaftar', [App\Http\Controllers\CompanyController::class, 'daftar'])->name('company');
Route::get('/company/perusahaan', [App\Http\Controllers\CompanyController::class, 'perusahaan'])->name('company');
Route::get('/company/lowongan', [App\Http\Controllers\CompanyController::class, 'lowongan'])->name('company');
Route::get('/company/profil', [App\Http\Controllers\CompanyController::class, 'user'])->name('company');
Route::get('/company/pendaftar/detail/{kode_transaksi}', [App\Http\Controllers\CompanyController::class, 'detail_pendaftar'])->name('detail_pendaftar');
Route::get('/company/perusahaan/detail/{kode_transaksi}', [App\Http\Controllers\CompanyController::class, 'detail_perusahaan'])->name('detail_perusahaan');
Route::get('/company/lowongan/detail/{kode}', [App\Http\Controllers\CompanyController::class, 'detail_lowongan'])->name('detail_lowongan');
Route::get('/company/detail_lowongan/{kode}', [App\Http\Controllers\CompanyController::class, 'det_lowongan'])->name('det_lowongan');
Route::get('/company/detail_pelamar/{kode}', [App\Http\Controllers\CompanyController::class, 'detail_pelamar'])->name('detail_pelamar');
Route::post('/company/update_password','App\Http\Controllers\CompanyController@update_password');
Route::post('/company/alamat','App\Http\Controllers\CompanyController@alamat');
Route::get('/company/addlowongan', [App\Http\Controllers\CompanyController::class, 'add_lowongan'])->name('company');
Route::post('/company/savelowongan','App\Http\Controllers\CompanyController@savelowongan');
Route::get('/company/edit_lowongan/{kode}', [App\Http\Controllers\CompanyController::class, 'edit_lowongan'])->name('edit_lowongan');
Route::get('/company/perusahaan/edit/{kode_transaksi}', [App\Http\Controllers\CompanyController::class, 'edit_pendaftar'])->name('edit_pendaftar');
Route::get('/company/hapus_lowongan/{kode}', [App\Http\Controllers\CompanyController::class, 'hapus_lowongan'])->name('hapus_lowongan');
Route::get('/company/pendaftar/ubah/{kode}', [App\Http\Controllers\CompanyController::class, 'ubah_pendaftar'])->name('ubah_pendaftar');
Route::post('/company/perusahaan/updateperusahaan','App\Http\Controllers\CompanyController@updateperusahaan');
Route::post('/company/perusahaan/updatestatus','App\Http\Controllers\CompanyController@updatestatus');

 Route::get('/reset', function (){
 //Artisan::call('route:clear');
 // Artisan::call('cache:clear');
 // Artisan::call('config:clear');
 // Artisan::call('config:cache');
    Artisan::call('storage:link');
 });
