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
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return response()->json([
        'data' => 'Working',
        'status' => 1
    ]);
});


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

/* ---------------- APPINFO ---------------- */
Route::prefix('app-info')->group(function() {
    Route::get('/', [AppInfoController::class, 'view']);
});

/* ---------------- FAQ ---------------- */
Route::prefix('faq')->group(function() {
    Route::get('/', [FAQController::class, 'index']);
    Route::get('/{id}', [FAQController::class, 'view']);
});
Route::get('/faq-search/{search}', [FAQController::class, 'search']);
Route::get('/faq-all', [FAQController::class, 'indexAll']); 

 /* ---------------- GETTING STARTED ---------------- */
Route::prefix('getting-started')->group(function() {
    Route::get('/', [GettingStartedController::class, 'index']);
    Route::get('/{id}', [GettingStartedController::class, 'view']);
});
Route::get('/getting-started-search/{search}', [GettingStartedController::class, 'search']);
Route::get('/getting-started-all', [GettingStartedController::class, 'indexAll']); 

/* ---------------- MESSAGE ---------------- */
Route::prefix('message')->group(function() {
    Route::get('/', [MessageController::class, 'index']);
    Route::post('/', [MessageController::class, 'store']);
    Route::get('/{id}', [MessageController::class, 'view']);
});
Route::get('/message-search/{search}', [MessageController::class, 'search']);
Route::get('/message-all', [MessageController::class, 'indexAll']);  

/* ---------------- NEWS ---------------- */
Route::prefix('news')->group(function() {
    Route::get('/', [NewsController::class, 'index']);
    Route::get('/{id}', [NewsController::class, 'view']);
});
Route::get('/news-search/{search}', [NewsController::class, 'search']);
Route::get('/news-all', [NewsController::class, 'indexAll']);

/* ---------------- USER ---------------- */
Route::prefix('user')->group(function() {
    Route::get('/{id}', [UserController::class, 'view']);
});
Route::get('/user-search/{search}', [UserController::class, 'search']);
Route::get('/user-all', [UserController::class, 'indexAll']);

 /* ---------------- RECYCLE CENTER ---------------- */
Route::prefix('center')->group(function() {
    Route::get('/', [RecycleCenterController::class, 'index']);
    Route::get('/{id}', [RecycleCenterController::class, 'view']);
});
Route::get('/center-search/{search}', [RecycleCenterController::class, 'search']);
Route::get('/center-all', [RecycleCenterController::class, 'indexAll']);

/* -------------- SCHEDULE -------------- */
Route::prefix('schedule')->group(function() {
    Route::get('/', [RecycleScheduleController::class, 'index']);
    Route::get('/{id}', [RecycleScheduleController::class, 'view']);
});
Route::get('/schedule-customer-search/{search}', [RecycleScheduleController::class, 'searchOfCustomers']);
Route::get('/schedule-recycler-search/{search}', [RecycleScheduleController::class, 'searchOfRecyclers']);  
Route::get('/schedule-center-search/{search}', [RecycleScheduleController::class, 'searchOfCenters']);  
Route::get('/schedule-all', [RecycleScheduleController::class, 'indexAll']);  
Route::get('/schedule-by-user', [RecycleScheduleController::class, 'indexByUser']);  
Route::get('/schedule-of-customer', [RecycleScheduleController::class, 'indexOfCustomers']);  
Route::get('/schedule-of-recycler', [RecycleScheduleController::class, 'indexOfRecyclers']);  






