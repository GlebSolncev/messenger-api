<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Message\ListUserMessageController;
use App\Http\Controllers\Message\MarkAsReadMessageController;
use App\Http\Controllers\Message\StoreMessageController;
use App\Http\Controllers\User\ListUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', LoginController::class);
    Route::post('/register', RegisterController::class);
});

Route::middleware('auth:sanctum')->group(static function () {
    Route::get('/users', ListUserController::class);

    Route::get('/messages', ListUserMessageController::class);
    Route::patch('/messages/mark-as-read/{message_id}', MarkAsReadMessageController::class);
    Route::post('/messages', StoreMessageController::class);
});
