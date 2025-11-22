<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\BerryController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\MoveController;

Route::get('/', [PokemonController::class, 'home'])->name('home');

Route::get('/pokedex', [PokemonController::class, 'pokedex'])->name('pokedex');
Route::get('/pokemon/{name}', [PokemonController::class, 'show'])->name('pokemon.show');

Route::get('/berries', [BerryController::class, 'index'])->name('berries');
Route::get('/api/berry/{name}', [BerryController::class, 'api'])->name('api.berry');


Route::get('/types', [App\Http\Controllers\TypeController::class, 'index'])->name('types.index');
Route::get('/types/{type}', [App\Http\Controllers\TypeController::class, 'show'])->name('types.show');


Route::get('/moves', [MoveController::class, 'index'])->name('moves.index');
Route::get('/api/move/{name}', [MoveController::class, 'api'])->name('moves.api');
