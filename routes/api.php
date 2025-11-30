<?php

use App\Http\Controllers\Api\BaivietApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/baiviet', [BaivietApiController::class, 'index']);
Route::get('/baiviet/{slug}', [BaivietApiController::class, 'show']);
Route::get('/danhmuc', [BaivietApiController::class, 'danhmuc']);