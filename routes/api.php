<?php

use App\Http\Controllers\ExternalProductController;
use App\Http\Controllers\PartnerWebhookController;
use App\Http\Controllers\StudentIntegrationController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ExternalProductController::class, 'index']);

Route::post('/students/import', [StudentIntegrationController::class, 'store']);

Route::post('/partner/webhook', [PartnerWebhookController::class, 'store']);