<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;



Route::get("/", [ProductController::class,"index"])->name("product.index");

Route::post("/add-to-cart/{productId}", [CartController::class,"addToCart"])->name("cart.add");