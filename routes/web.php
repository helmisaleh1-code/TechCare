<?php
use App\Http\Controllers\{AuthController,TechCareController,AdminController,ChatController,DiagnosticIntakeController,DiagnosticAdminController};
use Illuminate\Support\Facades\Route;
// Only the token-authenticated JSON endpoint is exempt from browser CSRF.
Route::post('/api/diagnostics', [DiagnosticIntakeController::class, 'store'])
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
    ->middleware('throttle:12,1')->name('diagnostics.intake');
Route::get('/', [TechCareController::class,'home'])->name('home');
Route::get('/assistant', [ChatController::class,'index'])->name('assistant');
Route::post('/assistant', [ChatController::class,'reply'])->middleware('throttle:10,1')->name('assistant.reply');
Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'loginForm'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');
    Route::get('/register',[AuthController::class,'registerForm'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function(){
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard',[TechCareController::class,'dashboard'])->name('dashboard');
    Route::get('/booking',[TechCareController::class,'bookingForm'])->name('booking.create');
    Route::post('/booking',[TechCareController::class,'book'])->middleware('throttle:10,1')->name('booking.store');
    Route::patch('/booking/{booking}/cancel',[TechCareController::class,'cancel'])->name('booking.cancel');
    Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminOnly::class)->group(function(){
        Route::get('/',[AdminController::class,'index'])->name('index');
        Route::get('/services',[AdminController::class,'services'])->name('services');
        Route::post('/services',[AdminController::class,'storeService'])->name('services.store');
        Route::patch('/services/{service}',[AdminController::class,'updateService'])->name('services.update');
        Route::patch('/bookings/{booking}',[AdminController::class,'updateBooking'])->name('bookings.update');
        Route::get('/customers',[AdminController::class,'customers'])->name('customers');
        Route::get('/diagnostics',[DiagnosticAdminController::class,'index'])->name('diagnostics.index');
        Route::post('/diagnostics/codes',[DiagnosticAdminController::class,'issueCode'])->middleware('throttle:10,1')->name('diagnostics.codes');
        Route::get('/diagnostics/{diagnostic}',[DiagnosticAdminController::class,'show'])->name('diagnostics.show');
        Route::patch('/diagnostics/{diagnostic}',[DiagnosticAdminController::class,'update'])->name('diagnostics.update');
        Route::delete('/diagnostics/{diagnostic}',[DiagnosticAdminController::class,'destroy'])->name('diagnostics.destroy');
    });
});
