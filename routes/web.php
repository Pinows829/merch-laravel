<?php
use App\Http\Controllers\SystemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// "/" sends everyone to the right place
Route::get('/', function () {
    if (!Auth::check()) return redirect()->route('login');
    return redirect(Auth::user()->role == 'student' ? route('home') : route('admin.dashboard'));
});

// only for people who are NOT logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// students only
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/home', [ShopController::class, 'home'])->name('home');
    Route::get('/college/{college}', [ShopController::class, 'college'])->name('college');
    Route::get('/product/{product}', [ShopController::class, 'product'])->name('product');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
});

// admins only (college admin and system admin)
Route::middleware(['auth', 'role:college_admin,system_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/inventory', [AdminController::class, 'inventory'])->name('inventory');
    Route::post('/inventory/{id}', [AdminController::class, 'updateStock'])->name('inventory.update');
    Route::get('/photos', [AdminController::class, 'photos'])->name('photos');
    Route::post('/photos/{id}', [AdminController::class, 'updatePhoto'])->name('photos.update');

    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');

    Route::get('/orders', [AdminController::class, 'orderList'])->name('orders');
    Route::post('/orders/{id}', [AdminController::class, 'updateOrder'])->name('orders.update');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/stock-alerts', [ReportController::class, 'stockAlerts'])->name('reports.stock');

// system admin only
Route::middleware('role:system_admin')->group(function () {
    Route::get('/colleges', [SystemController::class, 'colleges'])->name('colleges');
    Route::post('/colleges', [SystemController::class, 'saveCollege'])->name('colleges.save');

    Route::get('/users', [SystemController::class, 'users'])->name('users');
    Route::post('/users', [SystemController::class, 'createAdmin'])->name('users.create');
    Route::post('/users/{user}/password', [SystemController::class, 'resetPassword'])->name('users.reset');
    });
});
