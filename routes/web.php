<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/trello/redirect', [AuthController::class, 'redirect']);
Route::get('/auth/trello/callback', [AuthController::class, 'callback']);
Route::get('/auth/logout', [AuthController::class, 'logout']);

Route::get('/api/boards', [TicketController::class, 'getBoards']);
Route::get('/api/boards', [TicketController::class, 'getBoards']);
Route::get('/api/lists', [TicketController::class, 'getLists']);
Route::post('/api/tickets', [TicketController::class, 'store']);
