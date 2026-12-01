<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\AddressController;
use Illuminate\Support\Facades\Route;

// Admin controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\ClientStoryController as AdminClientStoryController;


Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/shop', [FrontendController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [FrontendController::class, 'product'])->name('product.show');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/api/search/live', [FrontendController::class, 'liveSearch'])->name('api.search.live');

// PWA Download App Landing Page
Route::view('/download-app', 'frontend.download_app')->name('download.app');

// Policy Pages (Razorpay compliant)
Route::get('/terms-and-conditions', [FrontendController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [FrontendController::class, 'privacy'])->name('privacy');
Route::get('/refund-policy', [FrontendController::class, 'refund'])->name('refund');
Route::get('/cancellation-policy', [FrontendController::class, 'cancellation'])->name('cancellation');
Route::get('/shipping-policy', [FrontendController::class, 'shipping'])->name('shipping');

// API/Ajax Routes for Cart, Wishlist, and Quick View
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.removeCoupon');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Checkout Routes (Supports both Guests & Registered Customers)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/razorpay-callback', [CheckoutController::class, 'handleRazorpayCallback'])->name('checkout.razorpay.callback');
Route::get('/checkout/cancel-payment', [CheckoutController::class, 'cancelRazorpayPayment'])->name('checkout.razorpay.cancel');
Route::get('/order-success/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');

// Authenticated Customer Dashboard & Orders
Route::middleware('auth')->group(function () {
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/return', [CustomerOrderController::class, 'requestReturn'])->name('orders.return');
    Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancelOrder'])->name('orders.cancel');
});

Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::get('/wishlist/count', [WishlistController::class, 'count'])->name('wishlist.count');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');

Route::get('/api/product/{slug}', [FrontendController::class, 'apiProductDetails'])->name('api.product.details');
Route::get('/api/reverse-geocode', [CheckoutController::class, 'reverseGeocode'])->name('api.reverse_geocode');
Route::get('/api/delhivery/serviceability', [FrontendController::class, 'checkDelhiveryServiceability'])->name('api.delhivery.serviceability');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $orders = App\Models\Order::where('user_id', $user->id)->with(['items.product'])->latest()->get();
    $addresses = $user->addresses()->latest()->get();
    $defaultAddress = $addresses->where('is_default', true)->first() ?? $addresses->first();
    $wishlistIds = session()->get('wishlist', []);
    $wishlistCount = count($wishlistIds);
    $cartCount = count(session()->get('cart', []));
    
    // Active in-pipeline orders
    $activeOrders = $orders->whereIn('status', ['pending', 'processing', 'shipped']);
    $latestActiveOrder = $activeOrders->first();

    return view('dashboard', compact(
        'orders', 
        'addresses', 
        'defaultAddress', 
        'wishlistCount', 
        'cartCount', 
        'activeOrders', 
        'latestActiveOrder'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Addresses
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.setDefault');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    // Payment Methods
    // Route::get('/payment-methods', [\App\Http\Controllers\PaymentMethodController::class, 'index'])->name('payment-methods.index');
    // Route::post('/payment-methods', [\App\Http\Controllers\PaymentMethodController::class, 'store'])->name('payment-methods.store');
    // Route::delete('/payment-methods/{paymentMethod}', [\App\Http\Controllers\PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');
});

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


// Custom Admin Panel routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('testimonials', AdminTestimonialController::class);
    Route::resource('client-stories', AdminClientStoryController::class);
    Route::resource('coupons', AdminCouponController::class);
    Route::resource('banners', AdminBannerController::class);
    
    // Orders
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('orders/{order}/shiprocket/create', [AdminOrderController::class, 'createShiprocketShipment'])->name('orders.shiprocket.create');
    Route::get('orders/{order}/shiprocket/track', [AdminOrderController::class, 'trackShiprocketShipment'])->name('orders.shiprocket.track');
    Route::post('orders/{order}/delhivery/create', [AdminOrderController::class, 'createDelhiveryShipment'])->name('orders.delhivery.create');
    Route::get('orders/{order}/delhivery/track', [AdminOrderController::class, 'trackDelhiveryShipment'])->name('orders.delhivery.track');
    Route::post('orders/{order}/delhivery/pickup', [AdminOrderController::class, 'requestDelhiveryPickup'])->name('orders.delhivery.pickup');
    Route::post('orders/{order}/delhivery/cancel', [AdminOrderController::class, 'cancelDelhiveryShipment'])->name('orders.delhivery.cancel');

    // Users / Customers
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggleStatus');

    // Settings
    Route::get('settings', [AdminController::class, 'settings'])->name('settings.edit');
    Route::post('settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

require __DIR__.'/auth.php';

// Razorpay Webhook
Route::post(
    '/webhook/razorpay',
    [CheckoutController::class, 'razorpayWebhook']
)->name('webhook.razorpay');

Route::get('/sitemap.xml', [FrontendController::class, 'sitemap'])->name('sitemap');


// --- Shared Hosting Deployment Routes ---
Route::get('/optimize-clear', function() {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    \Illuminate\Support\Facades\Artisan::call('view:clear');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    return "Application optimized and caches cleared for live server!";
});

Route::get('/create-storage-link', function() {
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    return "Storage link created successfully!";
});