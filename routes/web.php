<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanMonitoringBahanBakuController;
use App\Http\Controllers\LaporanTransaksiController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Redirect;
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

Route::get('/', function () {
    return Redirect::route('login');
});

// Authentication Routes...
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes...
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Password Reset Routes...
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm']);
Route::post('password/email', [ForgotPasswordController::class, 'showLinkRequestForm']);
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm']);
Route::post('password/reset', [ResetPasswordController::class, 'reset']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::group(['middleware' => 'auth'], function() {
    Route::group(['prefix' => 'change-password'], function() {
        Route::get('/', [PegawaiController::class, 'changePassword']);
        Route::post('{nip}/save', [PegawaiController::class, 'changePasswordSave']);
    });

    Route::group(['prefix' => 'pegawai'], function() {
        Route::get('/', [PegawaiController::class, 'index'])->name('index_pegawai');
        Route::get('/create', [PegawaiController::class, 'create'])->name('create_pegawai');
        Route::post('/', [PegawaiController::class, 'store']);
        Route::get('/{nip}/edit', [PegawaiController::class, 'edit'])->name('edit_pegawai');
        Route::get('/{nip}/change-password', [PegawaiController::class, 'changePasswordPegawai'])->name('change_password_pegawai');
        Route::post('/{nip}/update', [PegawaiController::class, 'update']);
        Route::delete('/{nip}/delete', [PegawaiController::class, 'destroy']);
    });

    Route::group(['prefix' => 'bahan-baku'], function() {
        Route::get('/', [BahanBakuController::class, 'index'])->name('index_bahan_baku');
        Route::get('/create', [BahanBakuController::class, 'create'])->name('create_bahan_baku');
        Route::get('/get-data-bahan-baku', [BahanBakuController::class, 'getDataBahanBaku']);
        Route::post('/', [BahanBakuController::class, 'store']);
        Route::get('/{id}/edit', [BahanBakuController::class, 'edit'])->name('edit_bahan_baku');
        Route::post('/{id}/update', [BahanBakuController::class, 'update']);
        Route::delete('/{id}/delete', [BahanBakuController::class, 'destroy']);
    });

    Route::group(['prefix' => 'menu'], function() {
        Route::get('/', [MenuController::class, 'index'])->name('index_menu');
        Route::get('/create', [MenuController::class, 'create'])->name('create_menu');
        Route::get('/get-data-menu', [MenuController::class, 'getDataMenu']);
        Route::post('/', [MenuController::class, 'store']);
        Route::get('/{id}/edit', [MenuController::class, 'edit'])->name('edit_menu');
        Route::post('/{id}/update', [MenuController::class, 'update']);
        Route::delete('/{id}/delete', [MenuController::class, 'destroy']);
    });

    Route::group(['prefix' => 'transaksi'], function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index_transaksi');
        Route::get('/create', [TransaksiController::class, 'create'])->name('create_transaksi');
        Route::get('{no_transaksi}/bayar', [TransaksiController::class, 'bayarTransaksi'])->name('bayar_transaksi');
        Route::post('{no_transaksi}/bayar', [TransaksiController::class, 'prosesBayarTransaksi']);
        Route::get('{no_transaksi}/detail', [TransaksiController::class, 'show'])->name('detail_transaksi');
        Route::get('{no_transaksi}/print', [TransaksiController::class, 'print']);
        Route::post('/', [TransaksiController::class, 'store']);
        Route::post('/{no_transaski}/{status}/change-status', [TransaksiController::class, 'changeStatus']);
    });

    Route::group(['prefix' => 'laporan-monitoring-bahan-baku'], function () {
        Route::get('/', [LaporanMonitoringBahanBakuController::class, 'index'])->name('index_laporan_monitoring_bahan_baku');
        Route::get('export-template', [LaporanMonitoringBahanBakuController::class, 'exportExcel']);
        Route::get('{id}/download-detail', [LaporanMonitoringBahanBakuController::class, 'downloadExcelDetail']);
        Route::post('import-excel', [LaporanMonitoringBahanBakuController::class, 'importExcel']);
        Route::get('export-excel-failure', [LaporanMonitoringBahanBakuController::class, 'exportExcelFailure']);
    });

    Route::group(['prefix' => 'laporan-transaksi'], function () {
        Route::get('/', [LaporanTransaksiController::class, 'index'])->name('index_laporan_transaksi');
        Route::get('/download-harian', [LaporanTransaksiController::class, 'downloadHarian']);
        Route::get('/download-mingguan', [LaporanTransaksiController::class, 'downloadMingguan']);
        Route::get('/download-bulanan', [LaporanTransaksiController::class, 'downloadBulanan']);
    });
});
