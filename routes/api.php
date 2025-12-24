<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MedicalFileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('students',StudentController::class);

// Route::apiResource('medicalFiles',MedicalFileController::class);

Route::post('medical-files/{student}',[MedicalFileController::class,'store']);
Route::get('medical-files',[StudentController::class,'index']);
Route::put('medical-files/{medicalFile}',[MedicalFileController::class,'update']);


Route::post('categories',[CategoryController::class,'store']);
Route::get('category-prducts/{category}',[CategoryController::class,'show']);
Route::delete('categories/{category}',[CategoryController::class,'destroy']);

Route::post('products/{category}',[ProductController::class,'store']);
Route::get('products/{product}',[ProductController::class,'showProductDetails']);

