<?php

use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// Home page (normal users)
// Main landing route
Route::get('/', function () {
    if (Auth::check()) {
        // Logged in → redirect to dashboard
        return redirect()->route('admin.dashboard');
    } else {
        // Not logged in → show frontend home
        return app(LeadsController::class)->homePage();
    }
})->name('index'); // Give the '/' route a name
Route::get('/home', [LeadsController::class, 'homePage'])->name('homePage');

// Leads public page
Route::get('/leads', [LeadsController::class, 'index'])
    ->name('leads.index');

Route::get('/leads/create', [LeadsController::class, 'create'])
    ->name('leads.create');

Route::get('/leads/edit/{id}', [LeadsController::class, 'edit'])
    ->name('leads.edit');

Route::put('/leads/{id}', [LeadsController::class, 'update'])
    ->name('leads.update');

Route::post('/leads', [LeadsController::class, 'store'])
    ->name('leads.store');

// PDF route
Route::get('/prestige-event-proposal', function () {
    $path = public_path('event-proposal.pdf');
    return response()->file($path);
})->name('prestige.pdf');

// Language switch
Route::get('index/{locale}', [HomeController::class, 'lang']);

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Auth::routes(['verify' => true]);

/*
|--------------------------------------------------------------------------
| Admin Routes (Dashboard & Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Leads management (admin)
    Route::get('/leads/index', [LeadsController::class, 'list'])
        ->name('leads.index'); // admin leads list
    Route::delete('/leads/delete/{id}', [LeadsController::class, 'destroy'])
        ->name('leads.destroy'); // admin leads list


    // Testimonials CRUD
    Route::resource('testimonials', TestimonialController::class);

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.list');
});

/*
|--------------------------------------------------------------------------
| Other Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::post('/update-profile/{id}', [HomeController::class, 'updateProfile'])
        ->name('updateProfile');

    Route::post('/update-password/{id}', [HomeController::class, 'updatePassword'])
        ->name('updatePassword');

    Route::get('/root', [HomeController::class, 'root'])
        ->name('root');
});
