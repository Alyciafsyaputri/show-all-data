<?php

use App\Http\Controllers\BagController;
use App\Models\Bag;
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
    return view('bag');
})->name('bag');

Route::post('/submit',[BagController::class, 'submit'])->name('bag.submit');

Route::get('semua',function(){
    $bag = Bag::all();
    return view('semua', ['bag'=> $bag]);
}); // bagian show all data itu ada lanjutanya di repositories saya yg namanya create 
    //disitu ada semua,blade.php code yang akan menampilkan show all data yang telah sy panggil si web.php
