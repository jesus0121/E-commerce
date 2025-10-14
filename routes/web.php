<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', function () {
    return view('List products');
});

Route::get('/products/{id}/{category?}', function ($id, $category = null) {
    if ($category != null){
        
        return 'Detail products: ' . $id . ". With category: ". $category;

    }else {
        return 'Detail products: ' . $id;
    }    
});
Route::get('/products', [ProductController::class, 'index'] );

Route::get('/products/create', [ProductController::class, 'create']);
Route::get('/products/{id}/{category?}', [ProductController::class, 'detail']);