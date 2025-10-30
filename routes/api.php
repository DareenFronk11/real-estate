<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyTypeController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ImageMController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware('auth:api')->group(function () {
    Route::get('logout',[AuthController::class, 'logout']);
    Route::apiResource('/propertyType', PropertyTypeController::class);
    Route::apiResource('/city', CityController::class);
    Route::apiResource('/property', PropertyController::class);
    Route::get('/property-user', [PropertyController::class, 'propertyUser']);
    Route::apiResource('/image', ImageMController::class);

    Route::middleware('auth:api')->prefix('favorites')->group(function () {
    Route::get('/', [FavoriteController::class, 'index']);
    Route::post('/', [FavoriteController::class, 'store']);
    Route::get('/{id}', [FavoriteController::class, 'show']);
    Route::delete('/{id}', [FavoriteController::class, 'destroy']);
    Route::get('/user/{userId}', [FavoriteController::class, 'getByUser']);
    Route::get('/property/{propertyId}', [FavoriteController::class, 'getByProperty']);


    Route::get('/reviews', [ReviewController::class, 'index']);

    // إضافة تقييم جديد
    Route::post('/reviews', [ReviewController::class, 'store']);
    
    // جلب تقييم محدد
    Route::get('/reviews/{id}', [ReviewController::class, 'show']);
    
    // تحديث تقييم
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    
    // حذف تقييم
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
    
    // جلب تقييمات المستخدم المحدد
    Route::get('/reviews/user/{userId}', [ReviewController::class, 'getByUser']);
    
    // جلب تقييمات العقار المحدد
    Route::get('/reviews/property/{propertyId}', [ReviewController::class, 'getByProperty']);
    
    // جلب متوسط تقييم العقار المحدد
    Route::get('/reviews/property/{propertyId}/average', [ReviewController::class, 'getAverageRatingByProperty']);




    Route::get('/transactions', [TransactionController::class, 'index']);

    // إضافة معاملة جديدة
    Route::post('/transactions', [TransactionController::class, 'store']);
    
    // جلب معاملة محددة
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    
    // تحديث معاملة
    Route::put('/transactions/{id}', [TransactionController::class, 'update']);
    
    // حذف معاملة
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
    
    // جلب معاملات المستخدم المحدد
    Route::get('/transactions/user/{userId}', [TransactionController::class, 'getByUser']);
    
    // جلب معاملات العقار المحدد
    Route::get('/transactions/property/{propertyId}', [TransactionController::class, 'getByProperty']);
    
    // جلب معاملات بنوع محدد
    Route::get('/transactions/type/{transactionType}', [TransactionController::class, 'getByType']);
    
    // جلب معاملات بحالة محددة
    Route::get('/transactions/status/{transactionStatus}', [TransactionController::class, 'getByStatus']);




    });


   

    

    //Transiction Route




   

});

