<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,PublicController};
use App\Http\Controllers\Satpam\{DashboardController as SatpamDashboard,TamuWalkInController,BukuTamuController};
use App\Http\Controllers\GuruPiket\{DashboardController as GuruDashboard,IzinController};
use App\Http\Controllers\Satpam\PenjemputanController;
use App\Http\Controllers\GuruPiket\{DataMasterController,LaporanController};

Route::get('/', [PublicController::class,'landing'])->name('landing');
Route::get('/pra-registrasi',[PublicController::class,'praRegistrasiForm'])->name('pra-registrasi');
Route::post('/pra-registrasi',[PublicController::class,'praRegistrasi']);
Route::get('/cek-status',[PublicController::class,'cekStatusForm'])->name('cek-status');
Route::post('/cek-status',[PublicController::class,'cekStatus']);
Route::get('/login',[AuthController::class,'loginForm'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->name('logout')->middleware('auth');

Route::prefix('satpam')->name('satpam.')->middleware(['auth','role:satpam'])->group(function(){
    Route::get('/',SatpamDashboard::class)->name('dashboard');
    Route::get('/tamu-baru',[TamuWalkInController::class,'create'])->name('tamu-baru');
    Route::post('/tamu-baru',[TamuWalkInController::class,'store'])->name('tamu-baru.store');
    Route::get('/cek-blacklist',[TamuWalkInController::class,'cekBlackList'])->name('cek-blacklist');
    Route::get('/buku-tamu',[BukuTamuController::class,'index'])->name('buku-tamu');
    Route::post('/kunjungan/{kunjungan}/check-in',[BukuTamuController::class,'checkIn'])->name('check-in');
    Route::post('/kunjungan/{kunjungan}/check-out',[BukuTamuController::class,'checkOut'])->name('check-out');
    Route::get('/penjemputan',[PenjemputanController::class,'index'])->name('penjemputan');
    Route::post('/penjemputan',[PenjemputanController::class,'store'])->name('penjemputan.store');
});

Route::prefix('guru-piket')->name('guru-piket.')->middleware(['auth','role:guru_piket'])->group(function(){
    Route::get('/',GuruDashboard::class)->name('dashboard');
    Route::get('/izin',[IzinController::class,'index'])->name('izin.index');
    Route::post('/izin/{kunjungan}/setujui',[IzinController::class,'setujui'])->name('izin.setujui');
    Route::post('/izin/{kunjungan}/tolak',[IzinController::class,'tolak'])->name('izin.tolak');
    Route::get('/data-master',[DataMasterController::class,'index'])->name('data-master');
    Route::post('/data-master/user',[DataMasterController::class,'storeUser'])->name('data-master.user');
    Route::post('/data-master/siswa',[DataMasterController::class,'storeSiswa'])->name('data-master.siswa');
    Route::post('/data-master/zona',[DataMasterController::class,'storeZona'])->name('data-master.zona');
    Route::post('/data-master/keperluan',[DataMasterController::class,'storeKeperluan'])->name('data-master.keperluan');
    Route::post('/data-master/blacklist',[DataMasterController::class,'storeBlacklist'])->name('data-master.blacklist');
    Route::post('/data-master/penjemput',[DataMasterController::class,'penjemputStore'])->name('data-master.penjemput');
    Route::post('/data-master/penjemput/{penjemput}/toggle',[DataMasterController::class,'penjemputToggle'])->name('data-master.penjemput.toggle');
    Route::get('/laporan',[LaporanController::class,'index'])->name('laporan');
    Route::get('/laporan/pdf',[LaporanController::class,'pdf'])->name('laporan.pdf');
    Route::get('/laporan/excel',[LaporanController::class,'excel'])->name('laporan.excel');
});
