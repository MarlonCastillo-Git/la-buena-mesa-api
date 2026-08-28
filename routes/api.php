<?php

use App\Http\Controllers\Api\MenuItemController;
use Illuminate\Support\Facades\Route;

Route::get('menu-items/category/{category}', [MenuItemController::class, 'byCategory']);
Route::apiResource('menu-items', MenuItemController::class);
