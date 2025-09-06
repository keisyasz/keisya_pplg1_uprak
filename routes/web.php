<?php

use App\Models\Menu;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/', function() {
    $menus = Menu::all(); 
    return view('welcome', compact('menus')); 
});

Route::resource('menus', MenuController::class);
Route::resource('pesanan', OrderController::class)->only(['index','create','store','destroy']);
