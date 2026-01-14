<?php

use App\Http\Controllers\Api\CodeApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('code')->group(function () {
    Route::post('/execute', [CodeApiController::class, 'executeCode']);
});
