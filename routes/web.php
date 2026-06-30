<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerOrderController;

/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', [WebsiteController::class, 'home'])->name('website.home');

Route::prefix('store')->group(function () {

    Route::get('/products', [WebsiteController::class, 'products'])
        ->name('website.products');

    Route::get('/products/{product}', [WebsiteController::class, 'productDetails'])
        ->name('website.product.details');

    Route::get('/categories', [WebsiteController::class, 'categories'])
        ->name('website.categories');

    Route::get('/categories/{category}', [WebsiteController::class, 'categoryProducts'])
        ->name('website.category.products');

    Route::get('/sub-categories', [WebsiteController::class, 'subCategories'])
        ->name('website.subcategories');

    Route::get('/brands', [WebsiteController::class, 'brands'])
        ->name('website.brands');

    Route::get('/brands/{brand}', [WebsiteController::class, 'brandProducts'])
        ->name('website.brand.products');
});

/*
|--------------------------------------------------------------------------
| CUSTOMER ORDER
|--------------------------------------------------------------------------
*/

Route::post('/order/store', [CustomerOrderController::class, 'store'])
    ->name('website.order.store');

Route::get('/about', [WebsiteController::class, 'about'])
    ->name('website.about');

Route::get('/contact', [WebsiteController::class, 'contact'])
    ->name('website.contact');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| ROLE DASHBOARDS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

Route::middleware(['auth', 'role:manager'])
    ->get('/manager/dashboard', function () {
        return view('manager.dashboard');
    })->name('manager.dashboard');

Route::middleware(['auth', 'role:employee'])
    ->get('/employee/dashboard', function () {
        return view('employee.dashboard');
    })->name('employee.dashboard');


/*
|--------------------------------------------------------------------------
| ADMIN & MANAGER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,manager'])->group(function () {

    Route::resource('categories', CategoryController::class);

    Route::resource('sub-categories', SubCategoryController::class);

    Route::resource('brands', BrandController::class);

    Route::resource('suppliers', SupplierController::class);

    Route::resource('products', ProductController::class);

    Route::resource('purchases', PurchaseController::class);

    Route::get('/reports/stock', [ReportController::class, 'stockReport'])
        ->name('reports.stock');

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER ORDERS
    |--------------------------------------------------------------------------
    */

    Route::resource('customer-orders', CustomerOrderController::class)
        ->only(['index', 'show', 'destroy']);

    Route::patch(
        '/customer-orders/{customerOrder}/status',
        [CustomerOrderController::class, 'updateStatus']
    )->name('customer-orders.status');

});


/*
|--------------------------------------------------------------------------
| SALES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,manager,employee'])->group(function () {

    Route::resource('sales', SaleController::class);

});


require __DIR__.'/auth.php';