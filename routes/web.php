<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\Profil;
use Illuminate\Support\Facades\Route;


Route::get('/product', [ProductController::class, 'index']);
Route::get('/', [ProductController::class, 'home']);

Route::middleware(['member'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/{id}', [CartController::class, 'store'])->name('cart.store');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/pay/{id}', [InvoiceController::class, 'pay'])->name('invoice.payment');
    Route::post('/pay/{id}', [InvoiceController::class, 'confirm'])->name('invoice.confirm');
    Route::get('/invoice',[InvoiceController::class, 'index']);
    Route::get('/member/logout', [UserController::class, 'memberlogout'])->name('logout');
    Route::get('/search', [ProductController::class, 'search'])->name('product.search');
    Route::get('/memeditmem/{id}', [ProfilController::class, 'edit'])->name('editmem');
    Route::post('/memupdatemem/{id}', [ProfilController::class, 'update'])->name('memberupdate');
});

Route::middleware(['admin'])->group(function () {
    Route::get('/adminmember', [AdminController::class, 'member'])->name('admin.memberadmin');
    Route::get('/admindash', [AdminController::class,'index']);
    Route::get('/adminpro', [AdminController::class,'product'])->name('admin.productadmin');
    Route::get('/admincat', [AdminController::class,'category'])->name('admin.categoryadmin');
    Route::get('/deletepro/{id}', [ProductController::class,'delete'])->name('deletepro');
    Route::get('/procreate',[ProductController::class,'create'])->name('admin.createpro');
    Route::get('/proedit/{id}',[ProductController::class,'edit'])->name('admin.editpro');
    Route::post('/proupdate/{id}',[ProductController::class,'update'])->name('admin.updatepro');
    Route::post('/prostore',[ProductController::class,'store'])->name('admin.storepro');
    Route::get('/catcreate',[CategoryController::class,'create'])->name('admin.createcat');
    Route::get('/catdelete/{id}',[CategoryController::class,'delete'])->name('deletecat');
    Route::post('/catstore',[CategoryController::class,'store'])->name('admin.storecat');
    Route::get('/catedit/{id}',[CategoryController::class,'edit'])->name('editcat');
    Route::post('/catupdate/{id}',[CategoryController::class,'update'])->name('admin.updatecat');
    Route::get('/admin/logout', [UserController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/status',[InvoiceController::class, 'index'])->name('admin.invoice.index');
    Route::get('/memcreate',[MemberController::class,'create'])->name('admin.createmember');
    Route::get('/memedit/{id}', [MemberController::class, 'edit'])->name('admin.editmem');
    Route::post('/memupdate/{id}', [MemberController::class, 'update'])->name('admin.memberupdate');
    Route::post('/memcstore',[MemberController::class,'store'])->name('admin.storemember');
    Route::get('/delete{id}', [MemberController::class, 'delete'])->name('admin.deletemem');
    Route::post('/admin/status/{id}',[InvoiceController::class, 'update'])->name('admin.invoice.update');
});
Route::get('/admin/login', [UserController::class, 'index'])->name('admin.login');
Route::post('/admin/authen', [UserController::class, 'auth'])->name('admin.authen');

Route::get('/member/login', [UserController::class, 'member'])->name('login-member');
Route::post('/member/authen', [UserController::class, 'authmember'])->name('member-auth');
