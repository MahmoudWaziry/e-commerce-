<?php


use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(ProductController::class)->group(function(){
Route::get('products','all');
Route::get('product/show/{id}','show');
Route::post('product/store','store');
Route::put('product/update/{id}','update');
Route::delete('product/delete/{id}','delete');
});