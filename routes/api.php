<?php

use App\Http\Controllers\Api\CodeApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('code')->group(function () {
    Route::get('/list', [CodeApiController::class, 'getLanguageList']);
    Route::post('/execute', [CodeApiController::class, 'executeCode']);
});
