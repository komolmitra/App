<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\courseComtroller;
use App\Http\Controllers\categoryCotroller;
use App\Http\Controllers\productController;
use App\Http\Controllers\unitController;
use App\Http\Controllers\categoryListController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('login', [courseComtroller::class, 'loginFunction'])->name('loginFunction');
Route::post('login', [courseComtroller::class, 'dataMatch'])->name('submit.form');

Route::get("/home", [courseComtroller::class, 'home'])->name('home1');
Route::get("/categoryCreate", [categoryCotroller::class, 'categoryCreate'])->name('categoryCreate');
Route::get("/productCreate", [productController::class, 'productCreate'])->name('productCreate');
Route::get("/unitcreate", [unitController::class, 'unitcreate'])->name('unitcreate');
Route::get("/categoryList", [categoryListController::class, 'categoryLt'])->name('categoryLt1');
Route::post("/categoryCreate", [categoryCotroller::class, 'categoryF'])->name('categoryFt');


