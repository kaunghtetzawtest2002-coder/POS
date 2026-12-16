<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::group(["prefix"=> "user" ,"middleware"=> ["userMiddleware"]], function () {

    Route::get("/home", [UserController::class,"home"])->name("user#home");

    Route::get("/detail/{id}",[UserController::class,"productDetail"])->name("user#productDetail");

    Route::post("/comment",[UserController::class,"comment"])->name("user#comment");

    Route::get("/comment/delete/{id}",[UserController::class,"commentDelete"])->name("user#commentDelete");

    Route::post("/rating",[UserController::class,"rating"])->name("user#rating");

    Route::get("/cart",[UserController::class,"cart"])->name("user#cart");

    Route::post("addcart",[UserController::class,"addcart"])->name("user#addcart");

    Route::get("/deleteCart",[UserController::class,"deleteCart"])->name("user#deleteCart");

    Route::get("/tempCart",[UserController::class,"tempCart"])->name("user#tempCart");

    Route::get("/payment",[UserController::class,"payment"])->name("user#payment");

    Route::post("/paymentPost",[UserController::class,"paymentPost"])->name("user#paymentPost");

    Route::get("/orderList",[UserController::class,"orderList"])->name("user#orderList");

    Route::get("/contactPage",[UserController::class,"contactPage"])->name("user#contactPage");

    Route::post("/contact",[UserController::class,"contact"])->name("user#contact");

    Route::group(["prefix" => "profile"],function(){
        Route::get("/edit",[UserProfileController::class,"editUserPage"])->name("profile#editUserPage");

        Route::post("/edit",[UserProfileController::class,"updateUser"])->name("profile#updateUser");

        Route::get("/password",[UserProfileController::class,"passwordPage"])->name("profile#passwordPage");

        Route::post("/password",[UserProfileController::class,"passChange"])->name("profile#passChange");


    });
});
