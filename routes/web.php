<?php

use App\Http\Controllers\jeniscontroller;
use App\Http\Controllers\klasicontroller;
use App\Http\Controllers\suratcontroller;
use App\Http\Controllers\dirjenController;
use App\http\Controllers\ganiscontroller;
use App\Http\Controllers\papucontroller;
use App\Http\Controllers\sekretcontroller;
use App\Http\Controllers\sessioncontroller;
use App\Http\Controllers\ttdppcontroller;
use App\Http\Controllers\ttdskrcontroller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
Route::group(['middleware' => ['auth']], function () {
    
    Route::get('/', function(){
        return view('/index');
    });
        
    Route::prefix('jenis')->name('jenis.')->group(function(){
        Route::get('/display', [jeniscontroller::class, 'display'])->name('display');
        Route::get('/ttdganis', [jeniscontroller::class, 'ttdganis'])->name('ttdganis');
        Route::post('/store_ttdgn', [jeniscontroller::class, 'store_ttdgn'])->name('store_ttdgn');
        Route::put('/update/{id}', [jeniscontroller::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [jeniscontroller::class, 'destroy'])->name('destroy');
    });

    Route::prefix('tdpapu')->name('tdpapu.')->group(function(){
        Route::get('/ttdpapu', [ttdppcontroller::class, 'ttdpapu'])->name('ttdpapu');
        Route::post('/store_ttdpp', [ttdppcontroller::class, 'store_ttdpp'])->name('store_ttdpp');
        Route::put('/update/{id}', [ttdppcontroller::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [ttdppcontroller::class, 'destroy'])->name('destroy');
    });

    Route::prefix('tdsekret')->name('tdsekret.')->group(function(){
        Route::get('/ttdsekr', [ttdskrcontroller::class, 'ttdsekr'])->name('ttdsekr');
        Route::post('/store_ttdsekr', [ttdskrcontroller::class, 'store_ttdsekr'])->name('store_ttdsekr');
        Route::put('/updatee/{id}', [ttdskrcontroller::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [ttdskrcontroller::class, 'destroy'])->name('destroy');
    });

    Route::prefix('klasifikasi')->name('klasifikasi.')->group(function(){
        Route::get('/display', [klasicontroller::class, 'display'])->name('display');
        Route::get('/create', [klasicontroller::class, 'create'])->name('create');
        Route::post('/store_klasi', [klasicontroller::class, 'store_klasi'])->name('store_klasi');
        Route::put('/update/{id}', [klasicontroller::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [klasicontroller::class, 'destroy'])->name('destroy');
    });


    Route::prefix('ganis')->name('ganis.')->group(function(){
        Route::get('/display', [ganiscontroller::class, 'display'])->name('display');
        Route::post('/store', [ganiscontroller::class, 'store'])->name('store');
        Route::post('/get-number', [ganiscontroller::class, 'getData'])->name('getData');
        Route::post('/get-number-update', [ganiscontroller::class, 'getDataUpdate'])->name('getDataUpdate');
        Route::get('/report',[ganiscontroller::class, 'report'])->name('report');
        Route::put('/update/{id}', [ganiscontroller::class, 'update'])->name('update');
        Route::get('/edit/{id}', [ganiscontroller::class, 'edit'])->name('edit');
        Route::delete('/destroy/{id}', [ganiscontroller::class, 'destroy'])->name('destroy');
        Route::get('/print/{tglawal}/{tglakhir}', [ganiscontroller::class, 'print'])->name('print');
    });

    Route::prefix('sekret')->name('sekret.')->group(function(){
        Route::get('/display', [sekretcontroller::class, 'display'])->name('display');
        Route::get('/create', [sekretcontroller::class, 'create'])->name('create');
        Route::post('/store', [sekretcontroller::class, 'store'])->name('store');
        Route::post('/get-number', [sekretcontroller::class, 'getData'])->name('getData');
        Route::post('/get-number-update', [sekretcontroller::class, 'getDataUpdate'])->name('getDataUpdate');
        Route::get('/edit/{id}', [sekretcontroller::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [sekretcontroller::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [sekretcontroller::class, 'destroy'])->name('destroy');
    });

    Route::prefix('papu')->name('papu.')->group(function(){
        Route::get('/display', [papucontroller::class, 'display'])->name('display');
        Route::post('/get-number', [papucontroller::class, 'getData'])->name('getData');
        Route::post('/get-number-update', [papucontroller::class, 'getDataUpdate'])->name('getDataUpdate');
        Route::post('/store', [papucontroller::class, 'store'])->name('store');
        Route::put('/update/{id}', [papucontroller::class, 'update'])->name('update');
        Route::get('/edit/{id}', [papucontroller::class, 'edit'])->name('edit');
        Route::delete('/destroy/{id}', [papucontroller::class, 'destroy'])->name('destroy');
    });
});

Auth::routes(['register']);

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'loginSubmit'])->name('loginSubmit');
Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
Route::get('/index', [App\Http\Controllers\HomeController::class, 'index'])->name('index');
