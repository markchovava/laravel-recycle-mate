<?php

use App\Http\Controllers\AppInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\GettingStartedController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RecycleCenterController;
use App\Http\Controllers\RecycleScheduleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::group(['middleware' => ['auth:sanctum']], function() {

    /* PROFILE */
    Route::prefix('profile')->group(function() {
        Route::get('/', [AuthController::class, 'view']);
        Route::post('/', [AuthController::class, 'update']);
    });
    Route::post('/password', [AuthController::class, 'password']);
    Route::post('/email', [AuthController::class, 'email']);
    Route::get('/logout', [AuthController::class, 'logout']);
    /* APPINFO */
    Route::prefix('app-info')->group(function() {
        Route::get('/', [AppInfoController::class, 'view']);
        Route::post('/', [AppInfoController::class, 'store']);
    }); 

    /* FAQ */
    Route::prefix('faq')->group(function() {
        Route::get('/', [FAQController::class, 'index']);
        Route::post('/', [FAQController::class, 'store']);
        Route::get('/{id}', [FAQController::class, 'view']);
        Route::post('/{id}', [FAQController::class, 'update']);
        Route::delete('/{id}', [FAQController::class, 'delete']);
    });
    Route::get('/faq-search/{search}', [FAQController::class, 'search']);
    Route::get('/faq-all', [FAQController::class, 'indexAll']);  

    /* GETTING STARTED */
    Route::prefix('getting-started')->group(function() {
        Route::get('/', [GettingStartedController::class, 'index']);
        Route::post('/', [GettingStartedController::class, 'store']);
        Route::get('/{id}', [GettingStartedController::class, 'view']);
        Route::post('/{id}', [GettingStartedController::class, 'update']);
        Route::delete('/{id}', [GettingStartedController::class, 'delete']);
    });
    Route::get('/getting-started-search/{search}', [GettingStartedController::class, 'search']);
    Route::get('/getting-started-all', [GettingStartedController::class, 'indexAll']); 

    /* MESSAGE */
    Route::prefix('message')->group(function() {
        Route::get('/', [MessageController::class, 'index']);
        Route::post('/', [MessageController::class, 'store']);
        Route::get('/{id}', [MessageController::class, 'view']);
        Route::post('/{id}', [MessageController::class, 'update']);
        Route::delete('/{id}', [MessageController::class, 'delete']);
    });
    Route::get('/message-search/{search}', [MessageController::class, 'search']);
    Route::get('/message-all', [MessageController::class, 'indexAll']);  

    /* NEWS */
    Route::prefix('news')->group(function() {
        Route::get('/', [NewsController::class, 'index']);
        Route::post('/', [NewsController::class, 'store']);
        Route::get('/{id}', [NewsController::class, 'view']);
        Route::post('/{id}', [NewsController::class, 'update']);
        Route::delete('/{id}', [NewsController::class, 'delete']);
    });
    Route::get('/news-search/{search}', [NewsController::class, 'search']);
    Route::get('/news-all', [NewsController::class, 'indexAll']);   
    /* RECYCLE CENTER */
    Route::prefix('center')->group(function() {
        Route::get('/', [RecycleCenterController::class, 'index']);
        Route::post('/', [RecycleCenterController::class, 'store']);
        Route::get('/{id}', [RecycleCenterController::class, 'view']);
        Route::post('/{id}', [RecycleCenterController::class, 'update']);
        Route::delete('/{id}', [RecycleCenterController::class, 'delete']);
    });
    Route::get('/center-search/{search}', [RecycleCenterController::class, 'search']);
    Route::get('/center-all', [RecycleCenterController::class, 'indexAll']);  
    /* USER */
    Route::prefix('user')->group(function() {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'view']);
        Route::post('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'delete']);
    });
    Route::get('/user-search/{search}', [UserController::class, 'search']);
    Route::get('/user-all', [UserController::class, 'indexAll']);


    /* -------------- SCHEDULE -------------- */
    Route::prefix('schedule')->group(function() {
        Route::get('/', [RecycleScheduleController::class, 'index']);
        Route::post('/', [RecycleScheduleController::class, 'store']);
        Route::get('/{id}', [RecycleScheduleController::class, 'view']);
        Route::post('/{id}', [RecycleScheduleController::class, 'update']);
        Route::delete('/{id}', [RecycleScheduleController::class, 'delete']);
    });
    Route::get('/schedule-of-customer', [RecycleScheduleController::class, 'indexOfCustomers']);  
    Route::get('/schedule-of-recycler', [RecycleScheduleController::class, 'indexOfRecyclers']);  
    Route::post('/schedule-of-customer', [RecycleScheduleController::class, 'storeOfCustomer']);  
    Route::post('/schedule-of-recycler/{id}', [RecycleScheduleController::class, 'updateOfRecycler']);  
    Route::get('/schedule-customer-search/{search}', [RecycleScheduleController::class, 'searchCustomers']);
    Route::get('/schedule-recycler-search/{search}', [RecycleScheduleController::class, 'searchOfRecyclers']);  
    Route::get('/schedule-center-search/{search}', [RecycleScheduleController::class, 'searchOfCenters']);  
    Route::get('/schedule-all', [RecycleScheduleController::class, 'indexAll']);  
    Route::get('/schedule-by-customer', [RecycleScheduleController::class, 'indexByCustomerId']);    
    Route::get('/schedule-by-customer/{search}', [RecycleScheduleController::class, 'searchByCustomerId']);    
    Route::get('/schedule-by-recycler', [RecycleScheduleController::class, 'indexByRecyclerId']);    
    Route::get('/schedule-by-recycler/{search}', [RecycleScheduleController::class, 'searchByRecyclerId']);    



});
