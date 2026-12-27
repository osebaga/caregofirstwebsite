<?php

use App\Http\Controllers\Api\WakalaWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Sasa endpoint yako itakuwa tayari: domain.com/api/wakala/sms-webhook
Route::post('/wakala/sms-webhook', [WakalaWebhookController::class, 'receiveSms']);
