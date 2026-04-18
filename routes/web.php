<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\user\CartController;
use App\Http\Controllers\user\CheckoutController;
use App\Http\Controllers\user\NavController;
use App\Http\Controllers\user\OrderController;
use App\Http\Controllers\user\ProductController as UserProductController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('userHome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
Route::get('redirect', [AuthController::class, 'redirect'])->name('redirect');
Route::middleware('admin')->group(function(){

Route::controller(CategoryController::class)->group(function () {
    Route::get('categories', 'all');
    Route::get('categoryAddForm', 'addCategoryForm');
    //Route::get('category/resetAddForm','reset');
    Route::post('categories/store', 'storeCategory');
    Route::get('category/show/{id}', 'show')->name('showCategory');
    Route::get('category/editForm/{id}', 'editCategoryForm');
    Route::put('category/update/{id}', 'updateCategory');
    Route::delete('category/delete/{id}', 'deleteCategory');
});

Route::controller(ProductController::class)->group(function () {
    Route::get('products', 'all')->name('allProducts');
    Route::get('product/show/{id}', 'show')->name('showProduct');
    Route::get('product/addForm', 'addProductForm');
    Route::post('product/store', 'store')->name('storeProduct');
    Route::get('product/editForm/{id}', 'updateForm');
    Route::post('product/update/{id}', 'update')->name('updateProduct');
    Route::delete('product/delete/{id}', 'delete')->name('deleteProduct');
});
});



Route::controller(UserProductController::class)->group(function () {
    Route::get('user/home', 'homeUserSide')->name('userHome');
    Route::get('products/user/{status}', 'userSideProducts');
    Route::get('product/user/show/{id}', 'showProductUserSide')->name('showProduct');
});
Route::middleware('auth')->group(function () {
    Route::controller(CartController::class)->group(function () {
    Route::post('addToCart/{product_id}', 'addToCart')->name('addToCart');
    Route::get('cart', 'cart')->name('myCart');
    Route::get('editCartButton/{product_id}', 'editCartButton')->name('editCartButton');
    Route::post('editCart/{product_id}', 'editCart')->name('editCart');
    Route::delete('deleteFromCart/{product_id}', 'deleteFromCart')->name('deleteFromCart');
});
Route::controller(CheckoutController::class)->group(function(){
Route::get('checkout/shipping','shippingForm')->name('shipping');
Route::post('checkout/shipping','shippingStore')->name('shippingStore');
Route::get('checkout/payment','paymentForm')->name('payment');
Route::post('checkout/payment','paymentStore')->name('paymentStore');
Route::get('checkout/review','checkoutReview')->name('checkoutReview');

});

Route::controller(OrderController::class)->group(function(){
    Route::post('checkout/placeOrder','placeOrder')->name('placeOrder');
    Route::get('orders','myOrders')->name('myOrders');
    Route::get('order/show/{id}','showOrder')->name('showOrder');
});
}); 

Route::controller(NavController::class)->group(function () {
    Route::get('about', 'about')->name('about');
    Route::get('contact', 'contact')->name('contact');
});
