<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlatController;

Route::get('/alat', [AlatController::class, 'index']);        // GET semua
Route::get('/alat/{id}', [AlatController::class, 'show']);   // GET by ID
Route::post('/alat', [AlatController::class, 'store']);      // POST
Route::put('/alat/{id}', [AlatController::class, 'update']); // PUT
Route::delete('/alat/{id}', [AlatController::class, 'destroy']); // DELETE
