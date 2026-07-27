<?php

use App\Http\Controllers\BemTeViController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BemTeViController::class, "index"]);

Route::get("/welcome", [BemTeViController::class, "welcome"]);