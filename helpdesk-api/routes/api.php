<?php

use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

// 問い合わせ API（認証なし）
Route::apiResource('inquiries', InquiryController::class)
    ->only(['index', 'store', 'update', 'destroy']);
