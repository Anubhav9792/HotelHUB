<?php


use App\Http\Controllers\Auth\VendorAuthController;
use App\Http\Controllers\Vendor\HotelController;
use App\Http\Controllers\Vendor\RoomController;
use App\Http\Controllers\Vendor\BookingController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotel-details');

Route::view("join", 'register')->name('join');
Route::view('Special-offers', 'Special-offers')->name('Special-offers');
Route::view('Browse-properties', 'Browse-properties')->name('Browse-properties');
Route::view('FAQ', 'FAQ')->name('FAQ');
Route::view('About-Us', 'About-Us')->name('About-Us');
Route::view('Contact', 'Contact')->name('Contact');
Route::get('view/{filename}', fn($file) => view($file));




Route::view('about', 'about')->name('about');
Route::view('contact', 'contact')->name('contact-us');
Route::view('pricing', 'pricing')->name('pricing');
Route::view('privacy', 'privacy')->name('privacy');
Route::view('help-center', 'help-center')->name('help-center');

Route::group(['prefix'=>'vendor', 'as'=>'vendor.', 'middleware' => ['auth:vendor']], function () {
    Route::controller(UserController::class)->group(function() {
        Route::view('/dashboard', 'vendor.user.dashboards.index')->name('user.dashboards.index');
        Route::view('profile','profile')->name("profile");
        Route::post('profile','updateProfile')->name("updateProfile");
        Route::view("/products", 'user.general.products.grid')->name("products");
        Route::get('transactions', 'transactions')->name('transactions');
        Route::get('investments', 'investments')->name('investments');
        Route::get('remove-transaction/{id}', 'deleteTransaction')->name('transaction.remove');
        Route::post('update-transaction', 'updateTransaction')->name('transaction.update');
        Route::get('rewards', 'rewards')->name('rewards');
        Route::get('my-wallet', 'wallet')->name('my-wallet');
    });

});


Route::get('vendor/login', [VendorAuthController::class, 'showLogin'])->name('vendor.login');
Route::get('vendor/register', [VendorAuthController::class, 'showRegister'])->name('vendor.register');

Route::get('logout', function(){
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::post('vendor/login', [VendorAuthController::class, 'login'])->name('vendor.login.submit');

Route::post('register', [ VendorAuthController::class, 'register'])->name('vendor.signup');

Route::get('clear', function(){
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('storage:link');
    dd(Artisan::output());
})->name('clear');


Route::middleware(['auth:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'dashboard'])->name('user.dashboards.index');
    Route::get('/bookings', [VendorDashboardController::class, 'bookings'])->name('bookings.index');
    Route::get('/rooms', [VendorDashboardController::class, 'rooms'])->name('rooms.index');
    Route::get('/settings', [VendorDashboardController::class, 'settings'])->name('settings');

    Route::resource('hotels', HotelController::class);
});
Route::middleware(['auth:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::resource('rooms', RoomController::class);
});
Route::middleware(['auth:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
});



