<?php

use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleInformationController;
use Illuminate\Support\Facades\Route;

Route::group(["prefix" => "admin", "middleware" => ["adminMiddleware"]], function () {

    Route::get("/home", [AdminDashboard::class, 'dashboard'])->name("admin#home");

    Route::group(["prefix" => "category"], function () {
        Route::get("/list", [CategoryController::class, 'list'])->name('category#list');

        Route::post('/create', [CategoryController::class, 'create'])->name('category#create');

        Route::get('/delete/{id}', [CategoryController::class, 'delete'])->name('category#delete');

        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('category#edit');

        Route::post('/update/{id}', [CategoryController::class, 'update'])->name('category#update');
    });

    Route::group(["prefix" => "product"], function () {
        Route::get("/list", [ProductController::class, 'list'])->name('product#list');

        Route::get("/create", [ProductController::class, "createPage"])->name('product#createPage');

        Route::post("/create", [ProductController::class, "create"])->name("product#create");

        Route::get("/delete/{id}", [ProductController::class, 'delete'])->name('product#delete');

        Route::get("/detail/{id}", [ProductController::class, 'detail'])->name('product#detail');

        Route::get("/edit/{id}", [ProductController::class, "edit"])->name('product#edit');

        Route::post("/update/{id}", [ProductController::class, "update"])->name('product#update');

    });

    Route::group(['prefix' => "profile"], function () {
        Route::get("/edit",[ProfileController::class,"editProfile"])->name("profile#editProfile");

        Route::post("/edit",[ProfileController::class,"updateProfile"])->name("profile#updateProfile");

        Route::get("/passwordChange", [ProfileController::class, 'passwordChangePage'])->name('profile#passwordChangePage');

        Route::post("/passwordChange", [ProfileController::class, 'passwordChange'])->name('profile#passwordChange');
    });

    Route::group(['prefix' => "order"], function () {
        Route::get("/list/{state?}",[OrderController::class,'orderList'])->name("admin#orderList");

        Route::get("/detail/{orderCode}",[OrderController::class,'orderDetail'])->name("admin#orderDetail");

        Route::get("/reject",[OrderController::class,'orderReject'])->name("admin#orderReject");

        Route::get("/accept",[OrderController::class,'orderAccept'])->name("admin#orderAccept");


    });

    Route::group(['prefix' => 'sale'],function(){
        Route::get('/infoList',[SaleInformationController::class,'infoList'])->name('sale#infoList');
    });

    Route::group(["middleware" => ["superadminMiddleware"]], function () {

        Route::group(['prefix' => "payment"], function () {
            Route::get("/list", [PaymentController::class, 'list'])->name('payment#list');

            Route::post("/create", [PaymentController::class, 'create'])->name('payment#create');

            Route::get('/delete/{id}', [PaymentController::class, 'delete'])->name('payment#delete');
        });

        Route::group(['prefix' => "account"], function(){
            Route::get("/createAdmin",[AdminDashboard::class,'createAdminPage'])->name("account#createAdminPage");

            Route::post("/createAdmin",[AdminDashboard::class,"createAdmin"])->name("account#createAdmin");

            Route::get("{accountType}/List",[AdminDashboard::class,"List"])->name("account#List");

            Route::get("/detail/{id}",[AdminDashboard::class,"detail"])->name("account#detail");

            Route::get("/delete/{id}",[AdminDashboard::class,"delete"])->name("account#delete");
        });
    });



});
