<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\DashboardController;

Route::get('/',[DashboardController::class, "index"])->name("dashboard");
Route::get('/inventory',[DashboardController::class, "inventory"])->name("inventory");
Route::get('/booking',[DashboardController::class, "booking"])->name("booking");