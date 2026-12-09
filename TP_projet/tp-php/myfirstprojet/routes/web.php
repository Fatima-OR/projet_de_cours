<?php
use app\Http\Controllers\AccueilController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AccueilController::class, 'index']);


