<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\SystemInfoController;

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\NetworkController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\SiteController;

// Public home (already there, leave as-is)
Route::get('/', function () {
    return view('welcome', [
        'user' => auth()->user(),
    ]);
})->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();

    // If a super-admin somehow hits this route, send them to the admin dashboard
    if ($user && $user->hasRole('super-admin')) {
        return redirect()->route('admin.dashboard');
    }

    // Everyone else → Portal dashboard
    return redirect()->route('portal.dashboard');
    //
    })->middleware('auth')->name('dashboard');

Route::get('/profile', function () {
    return view('profile.edit', [
        'pageTitle' => 'Profile',
        'title'     => 'LISTOWISP Admin',
        'user'      => auth()->user(),
    ]);
})->middleware('auth')->name('profile.edit');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


Route::middleware(['auth', 'permission:portal.access'])
    ->prefix('portal')
    ->name('portal.')
    ->group(function () {
        Route::get('/', function () {
            return view('portal.dashboard', [
                'pageTitle' => 'Portal Dashboard',
                'title' => 'LISTOWISP Portal',
            ]);
        })->name('dashboard');
    });

Route::middleware(['auth', 'log.admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->middleware('permission:system.access')
      ->name('admin.dashboard');

    Route::get('/admin/system-info', [SystemInfoController::class, 'index'])
        ->middleware('permission:system.info.view')
        ->name('admin.system-info');

    Route::get('/admin/customers', [CustomerController::class, 'index'])
        ->middleware('permission:customers.view')
        ->name('admin.customers.index');

    Route::get('/admin/network', [NetworkController::class, 'index'])
        ->middleware('permission:network.view')
        ->name('admin.network.index');

    Route::get('/admin/billing', [BillingController::class, 'index'])
        ->middleware('permission:billing.view')
        ->name('admin.billing.index');

    Route::get('/admin/settings', [SettingsController::class, 'index'])
        ->middleware('permission:settings.access')
	->name('admin.settings.index');

   Route::get('/admin/locations', [LocationController::class, 'index'])
        ->middleware('permission:locations.view')
	->name('admin.locations.index');

    Route::get('/admin/locations/create', [LocationController::class, 'create'])
        ->middleware('permission:locations.create')
        ->name('admin.locations.create');

    Route::get('/admin/locations/{location}/edit', [LocationController::class, 'edit'])
        ->middleware('permission:locations.update')
        ->name('admin.locations.edit');

    Route::post('/admin/locations', [LocationController::class, 'store'])
        ->middleware('permission:locations.create')
        ->name('admin.locations.store');

    Route::put('/admin/locations/{location}', [LocationController::class, 'update'])
        ->middleware('permission:locations.update')
        ->name('admin.locations.update');

    Route::delete('/admin/locations/{location}', [LocationController::class, 'destroy'])
        ->middleware('permission:locations.delete')
        ->name('admin.locations.destroy');

    // Sites
    Route::get('/admin/sites', [SiteController::class, 'index'])
        ->middleware('permission:sites.view')
        ->name('admin.sites.index');

    Route::get('/admin/sites/create', [SiteController::class, 'create'])
        ->middleware('permission:sites.create')
        ->name('admin.sites.create');

    Route::get('/admin/sites/{site}/edit', [SiteController::class, 'edit'])
        ->middleware('permission:sites.update')
        ->name('admin.sites.edit');

    Route::post('/admin/sites', [SiteController::class, 'store'])
        ->middleware('permission:sites.create')
        ->name('admin.sites.store');

    Route::put('/admin/sites/{site}', [SiteController::class, 'update'])
        ->middleware('permission:sites.update')
        ->name('admin.sites.update');

    Route::delete('/admin/sites/{site}', [SiteController::class, 'destroy'])
        ->middleware('permission:sites.delete')
        ->name('admin.sites.destroy');
});
