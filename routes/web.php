<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [App\Http\Controllers\AuthenticationController::class, 'index'])->name('login.register.index');
Route::post('/login', [App\Http\Controllers\AuthenticationController::class, 'login'])->name('login');
Route::post('/register', [App\Http\Controllers\AuthenticationController::class, 'register'])->name('register');
// Protected routes for authenticated users only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthenticationController::class, 'logout'])->name('logout');
    Route::get('/', [App\Http\Controllers\AuthenticationController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [App\Http\Controllers\AuthenticationController::class, 'users'])->name('users.index');
    Route::post('/users/assign-role', [App\Http\Controllers\AuthenticationController::class, 'assignRole'])->name('users.assignRole');

    Route::middleware('can:isSuperAdmin')->group(function () {
        // Business Logic
        Route::get('/business-logics', [App\Http\Controllers\BusinessLogicController::class, 'index'])->name('business-logics.index');
        Route::post('/business-logics', [App\Http\Controllers\BusinessLogicController::class, 'store'])->name('business_logics.store');
        Route::post('/business-logics/edit', [App\Http\Controllers\BusinessLogicController::class, 'update'])->name('business_logics.edit');
        Route::get('/business-logics-delete/{id}', [App\Http\Controllers\BusinessLogicController::class, 'destroy'])->name('business-logics.destroy');

        // Roles
        Route::get('/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{id}', [App\Http\Controllers\RoleController::class, 'show'])->name('roles.show');
        Route::get('/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [App\Http\Controllers\RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
        Route::get('/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('roles.destroy');

        Route::get('/clients', [App\Http\Controllers\ClientController::class, 'index'])->name('clients.index');
        Route::get('/sites', [App\Http\Controllers\SiteController::class, 'index'])->name('sites.index');
        Route::get('/agencies', [App\Http\Controllers\AgencyController::class, 'index'])->name('agencies.index');

    });

    // Location Routes
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');          // List all locations
    Route::get('/locations/{id}', [LocationController::class, 'show'])->name('locations.show');        // View single location details
    Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');  // Form to create a new location
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');          // Store new location
    Route::get('/locations/{id}/edit', [LocationController::class, 'edit'])->name('locations.edit');   // Edit form
    Route::put('/locations/{id}', [LocationController::class, 'update'])->name('locations.update');    // Update location
    Route::get('/locations/{id}', [LocationController::class, 'destroy'])->name('locations.destroy'); // Delete location
    // Route::get('/business-logics-delete/{id}', [App\Http\Controllers\BusinessLogicController::class, 'destroy'])->name('business-logics.destroy');

    Route::get('/clients/{id}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{id}', [ClientController::class, 'update'])->name('clients.update');
    Route::get('/clients/delete/{id}', [ClientController::class, 'destroy'])->name('clients.destroy');

    Route::get('/sites/{id}', [App\Http\Controllers\SiteController::class, 'show'])->name('sites.show');
    Route::get('/sites/create', [App\Http\Controllers\SiteController::class, 'create'])->name('sites.create');
    Route::post('/sites', [App\Http\Controllers\SiteController::class, 'store'])->name('sites.store');
    Route::get('/sites/{id}/edit', [App\Http\Controllers\SiteController::class, 'edit'])->name('sites.edit');
    Route::put('/sites/{id}', [App\Http\Controllers\SiteController::class, 'update'])->name('sites.update');
    Route::get('/sites/delete/{id}', [App\Http\Controllers\SiteController::class, 'destroy'])->name('sites.destroy');

    Route::get('/agencies/{id}', [App\Http\Controllers\AgencyController::class, 'show'])->name('agencies.show');
    Route::get('/agencies/create', [App\Http\Controllers\AgencyController::class, 'create'])->name('agencies.create');
    Route::post('/agencies', [App\Http\Controllers\AgencyController::class, 'store'])->name('agencies.store');
    Route::get('/agencies/{id}/edit', [App\Http\Controllers\AgencyController::class, 'edit'])->name('agencies.edit');
    Route::put('/agencies/{id}', [App\Http\Controllers\AgencyController::class, 'update'])->name('agencies.update');
    Route::get('/agencies/delete/{id}', [App\Http\Controllers\AgencyController::class, 'destroy'])->name('agencies.destroy');

    // AJAX routes
    Route::get('business-dropdowns', [App\Http\Controllers\RoleController::class, 'businessLoadDropdowns']);
    Route::get('location-dropdowns', [App\Http\Controllers\RoleController::class, 'locationLoadDropdowns']);
    Route::get('client-dropdowns', [App\Http\Controllers\RoleController::class, 'clientLoadDropdowns']);
    Route::get('site-dropdowns', [App\Http\Controllers\RoleController::class, 'siteLoadDropdowns']);
    // Route::get('get-clients', [App\Http\Controllers\RoleController::class, 'getClients']);
    // Route::get('get-sites', [App\Http\Controllers\RoleController::class, 'getSites']);
    // Route::get('get-agencies', [App\Http\Controllers\RoleController::class, 'getAgencies']);

    // test
    Route::get('/test', [App\Http\Controllers\RoleController::class, 'test']);

});
