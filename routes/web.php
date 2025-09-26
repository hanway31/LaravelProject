<?php

use App\Http\Controllers\Admin\RecommendationRuleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products/{product}', [HomeController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
//Route::post('/cart/add/{product}', [HomeController::class, 'addToCart'])->name('home.cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

Route::get('/api/recommendations', [RecommendationRuleController::class, 'index'])->name('api.recommendations');
Route::get('/api/products/by-category/{category}', [AdminController::class, 'getProductsByCategory'])->name('api.products.by-category');

Route::post('/filter-recommendations', [HomeController::class, 'filterRecommendations'])->name('filter.recommendations');
//Route::post('/recommendation-feedback', [HomeController::class, 'feedback'])->name('recommendation.feedback');
Route::post('/recommendation/feedback', [RecommendationController::class, 'feedback'])->name('recommendation.feedback');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard')->middleware('admin');
    Route::get('/cabinet', [UserController::class, 'cabinet'])->name('user.cabinet');
    Route::put('/user/password', [UserController::class, 'updatePassword'])->name('user.password.update');
});
Route::post('/clear-session/{product}', [HomeController::class, 'clearSession'])->name('clear.session');
Route::get('/cart/survey', [CartController::class, 'survey'])->name('cart.survey');
Route::post('/cart/submit-survey', [CartController::class, 'submitSurvey'])->name('cart.submitSurvey');
Route::post('/api/recommendations', [CartController::class, 'getRecommendations'])->name('api.recommendations');

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/create', [AdminController::class, 'createOrder'])->name('admin.orders.create');
    Route::post('/orders', [AdminController::class, 'storeOrder'])->name('admin.orders.store');
    Route::get('/orders/{order}/edit', [AdminController::class, 'editOrder'])->name('admin.orders.edit');
    Route::put('/orders/{order}', [AdminController::class, 'updateOrder'])->name('admin.orders.update');
    Route::delete('/orders/{order}', [AdminController::class, 'destroyOrder'])->name('admin.orders.destroy');
    Route::get('/orders/export', [AdminController::class, 'exportOrders'])->name('admin.orders.export');

    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');

    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('admin.categories.create');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');

    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    Route::get('/recommendation-rules', [RecommendationRuleController::class, 'index'])->name('admin.recommendation-rules.index');
    Route::get('/recommendation-rules/create', [RecommendationRuleController::class, 'create'])->name('admin.recommendation-rules.create');
    Route::post('/recommendation-rules', [RecommendationRuleController::class, 'store'])->name('admin.recommendation-rules.store');
    Route::get('/recommendation-rules/{rule}/edit', [RecommendationRuleController::class, 'edit'])->name('admin.recommendation-rules.edit');
    Route::put('/recommendation-rules/{rule}', [RecommendationRuleController::class, 'update'])->name('admin.recommendation-rules.update');
    Route::delete('/recommendation-rules/{rule}', [RecommendationRuleController::class, 'destroy'])->name('admin.recommendation-rules.destroy');
});

require __DIR__.'/auth.php';
