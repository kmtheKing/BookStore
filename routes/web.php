<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Seller\BookController as SellerBookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\EnsureUserHasRole;

// Root route: public shop listing
Route::get('/', [HomeController::class, 'index'])->name('home');

// Public shop routes
Route::get('/shop/seller/{seller}', [ShopController::class, 'sellerShop'])->name('shop.seller');

require __DIR__.'/auth.php';

// Include debug routes in local environment
if (app()->environment('local')) {
    require __DIR__.'/debug.php';
}

// NEW GATEKEEPER ROUTE 
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Customer Routes
Route::middleware(['auth', \App\Http\Middleware\EnsureUserHasRole::class . ':customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
    Route::controller(App\Http\Controllers\Customer\BookController::class)->group(function () {
        Route::get('/books', 'index')->name('books.index');
        Route::get('/books/{book}', 'show')->name('books.show');
        Route::post('/books/{book}/cart', 'addToCart')->name('cart.add');
        Route::delete('/books/{book}/cart', 'removeFromCart')->name('cart.remove');
    });
});

// Admin Routes
Route::middleware(['auth', EnsureUserHasRole::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', AdminBookController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

// Seller Routes
Route::middleware(['auth', \App\Http\Middleware\EnsureUserHasRole::class . ':seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Seller\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('books', SellerBookController::class);
});

// Runtime debug route: show the kernel's route middleware map.
// Only available in local environment to avoid exposing internals in production.
if (app()->environment('local') || config('app.debug')) {
    Route::get('/_debug/middleware-map', function () {
        $kernel = app(\App\Http\Kernel::class);
        $ref = new \ReflectionClass($kernel);
        $prop = $ref->getProperty('routeMiddleware');
        $prop->setAccessible(true);
        $map = $prop->getValue($kernel);
        return response()->json($map);
    });

    // Dev helper: quick switch to seeded users for testing (admin/seller/customer)
    Route::get('/_debug/switch-user/{role}', function ($role) {
        $allowed = [
            'admin' => 'admin@example.com',
            'seller' => 'seller@example.com',
            'customer' => 'customer@example.com',
        ];

        if (! array_key_exists($role, $allowed)) {
            abort(404);
        }

        $user = \App\Models\User::where('email', $allowed[$role])->first();
        if (! $user) {
            abort(404);
        }

    \Illuminate\Support\Facades\Auth::logout();
    \Illuminate\Support\Facades\Auth::loginUsingId($user->id);

        // Redirect to role-specific dashboard for convenience
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'seller') {
                return redirect()->route('seller.dashboard');
            } else {
                return redirect()->route('customer.dashboard');
            }
    })->name('_debug.switch-user');
}

// Public book routes (show + cart)
Route::get('/books/{book}', [\App\Http\Controllers\BookController::class, 'show'])->name('books.show');
Route::post('/cart/add/{book}', [\App\Http\Controllers\BookController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [\App\Http\Controllers\BookController::class, 'cart'])->name('cart.index');
