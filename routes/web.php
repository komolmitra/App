<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\courseComtroller;
use App\Http\Controllers\categoryCotroller;
use App\Http\Controllers\productController;
use App\Http\Controllers\unitController;
use App\Http\Controllers\categoryListController;
use App\Http\Controllers\unitListController;
use App\Http\Controllers\productListController;
use App\Http\Controllers\CategoryController1;
use App\Http\Controllers\ProductController1;
use App\Http\Controllers\unitController1;
use App\Http\Controllers\UserController;
use App\Http\Controllers\sellController;
use App\Http\Controllers\SallersController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\OutletController;


   

Route::get('/', function () {
    return view('welcome');
});


Route::get('login', [courseComtroller::class, 'loginFunction'])->name('loginFunction');
Route::post('login', [courseComtroller::class, 'dataMatch'])->name('submit.form');

Route::middleware('checklogin')->group(function () {

Route::get("/home", [courseComtroller::class, 'home'])->name('home1');
Route::get("/categoryCreate", [categoryCotroller::class, 'categoryCreate'])->name('categoryCreate');
Route::get("/productCreate", [productController::class, 'productCreate'])->name('productCreate');
Route::get("/unitcreate", [unitController::class, 'unitcreate'])->name('unitcreate');
Route::get("/categoryList", [categoryListController::class, 'categoryLt'])->name('categoryLt1');
Route::post("/categoryCreate", [categoryCotroller::class, 'categoryF'])->name('categoryFt');

Route::post("/unitCreate", [unitController::class, 'unitcreateF'])->name('unitcreateFt');
Route::get("/unitList", [unitListController::class, 'unitListF'])->name('unitList');

Route::post("/productCreate", [productController::class, 'productCreateF'])->name('productCreateFT');
Route:: get("/productList", [productListController::class, 'productListF'])->name('productListFT');



Route::resource('category', CategoryController1::class);
Route::resource('product', ProductController1::class); 
Route::resource('unit', unitController1::class);
Route::resource('user', UserController::class);
Route::resource('sell', sellController::class);
Route::resource('company', CompanyController::class);
Route::resource('outlet', OutletController::class);


Route::get('/catproduct/{id}', [SallersController::class, 'catproduct'])->name('salers.catproduct');

});