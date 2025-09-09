<?php

use App\Http\Controllers\api\BannerController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\CustomerController;
use App\Http\Controllers\api\CoursecatagoryController;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\PurchaseController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// routes/api.php



    
Route::get('/getbanners',[BannerController::class,'getBanners']);
Route::get('/getcategories',[CategoryController::class,'getcategories']);
Route::get('/getsubcategory/{id}',[CategoryController::class,'getsubcategories']);
  Route::get('/getcustomers',[CustomerController::class,'getcustomers']);
Route::post('/customer/login', [CustomerController::class, 'login']);


Route::post('/customer/register', [CustomerController::class, 'register']);
Route::post('/forgot-password', [CustomerController::class, 'forgotPassword']);
Route::post('/reset-password', [CustomerController::class, 'resetPassword']);

Route::middleware('auth.customer')->group(function () {
Route::get('/customer/profile',[CustomerController::class,'profile']);
Route::post('/customer/profile-update', [CustomerController::class, 'updateProfile']);
Route::get('/customer/logout',[CustomerController::class,'logout']);
Route::get('/course-enroll', [CoursecatagoryController::class, 'course_enroll']);
Route::post('/watch-session', [CustomerController::class, 'watch_session']);
 Route::get('/last-watched-detailes', [CustomerController::class, 'lastWatcheddetailes']);
Route::post('/purchase-course', [PurchaseController::class, 'purchase']);
Route::post('/payment-response', [PurchaseController::class, 'handlePayment']);
Route::get('/vedio-download/{id}', [CoursecatagoryController::class, 'vedio_download']);
Route::post('/getdata', [CategoryController::class, 'getDetails']);
Route::get('/coursecategories', [CoursecatagoryController::class, 'index']);
     });
  Route::post('/coursecategories/detailes', [CoursecatagoryController::class, 'coursecatdetailes']);
Route::post('/customer/update-fcm-token', [CustomerController::class, 'updatetoken']);
Route::post('/resent-otp', [CustomerController::class, 'resendOtp']);
Route::post('/verify-email', [CustomerController::class, 'verifyemail']);
