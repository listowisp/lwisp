<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. They will be prefixed with /api.
|
*/

Route::prefix('v1')->group(function () {

    // Public health-check for API
    Route::get('/health', function () {
        return response()->json([
            'status'  => 'ok',
            'app'     => config('app.name'),
            'version' => 'v1',
        ]);
    })->name('api.v1.health');

    // Issue tokens
    Route::post('/auth/token', [AuthTokenController::class, 'issueToken'])
        ->name('api.v1.auth.token');

    // Example protected route
//    Route::middleware('auth:sanctum')->get('/me', function () {
//        $user = request()->user();
//
//        return response()->json([
//            'id'          => $user->id,
//            'name'        => $user->name,
//            'email'       => $user->email,
//            'roles'       => $user->getRoleNames(),
//            'permissions' => $user->getAllPermissions()->pluck('name'),
//        ]);
//    })->name('api.v1.me');

Route::middleware('auth:sanctum')->get('/me', [UserController::class, 'me'])
    ->name('api.v1.me');

});

