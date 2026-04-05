<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/* |-------------------------------------------------------------------------- | Web Routes |-------------------------------------------------------------------------- | | Here is where you can register web routes for your application. These | routes are loaded by the RouteServiceProvider and all of them will | be assigned to the "web" middleware group. Make something great! | */

Route::get('/', [PageController::class , 'showMainPage'])->name('view.main');
Route::get('/catalog', [PageController::class , 'showCatalogPage'])->name('view.catalog');
Route::get('/product/{id}', [PageController::class , 'showProductPage'])->name('view.product');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [PageController::class , 'showCartPage'])->name('view.cart');
    Route::get('/orders', [PageController::class , 'showOrdersPage'])->name('view.orders');

    Route::post('/cart/add/{product}', [CartController::class , 'add'])->name('cart.add');
    Route::post('/cart/update/{cart}', [CartController::class , 'update'])->name('cart.update');
    Route::post('/cart/remove/{cart}', [CartController::class , 'remove'])->name('cart.remove');

    Route::post('/order/create', [OrderController::class , 'store'])->name('order.create');
});

Route::get('/profile', [PageController::class , 'showProfilePage'])->name('view.profile');
Route::post('/profile/update/{id}', [AuthController::class , 'updateUser'])->name('profile.update');


Route::get('/register', [PageController::class , 'showRegisterPage'])->name('view.register');
Route::post('/register/store', [AuthController::class , 'register'])->name('register');


Route::get('/login', [PageController::class , 'showLoginPage'])->name('view.login');
Route::post('/login/store', [AuthController::class , 'login'])->name('login');


Route::post('/logout', [AuthController::class , 'logout'])->name('logout');

Route::prefix('/admin')
    ->middleware('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/products', [AdminController::class , 'showProductsPage'])->name('products');
        Route::get('/product/{id}', [AdminController::class , 'showProductPage'])->name('product');

        Route::get('/products/create', [AdminController::class , 'showCreateProductPage'])->name('product.create');
        Route::post('/products/store', [ProductController::class , 'storeProduct'])->name('product.store');

        Route::get('/products/edit/{id}', [AdminController::class , 'showEditProductPage'])->name('product.edit');
        Route::put('/products/update/{id}', [ProductController::class , 'updateProduct'])->name('product.update');

        Route::get('/products/delete/{id}', [AdminController::class , 'showDeleteProductPage'])->name('product.delete');
        Route::delete('/products/destroy/{id}', [ProductController::class , 'destroyProduct'])->name('product.destroy');

        Route::get('/categories', [AdminController::class , 'showCategoriesPage'])->name('categories');

        Route::get('/categories/create', [AdminController::class , 'showCreateCategoryPage'])->name('category.create');
        Route::post('/categories/store', [CategoryController::class , 'storeCategory'])->name('category.store');

        Route::get('/categories/edit/{id}', [AdminController::class , 'showEditCategoryPage'])->name('category.edit');
        Route::put('/categories/update/{id}', [CategoryController::class , 'updateCategory'])->name('category.update');

        Route::get('/categories/delete/{id}', [AdminController::class , 'showDeleteCategoryPage'])->name('category.delete');
        Route::delete('/categories/destroy/{id}', [CategoryController::class , 'deleteCategory'])->name('category.destroy');

        Route::get('/orders', [AdminController::class , 'showOrdersPage'])->name('orders');
        Route::patch('/orders/{order}/status', [AdminController::class , 'updateOrderStatus'])->name('orders.updateStatus');
    });
