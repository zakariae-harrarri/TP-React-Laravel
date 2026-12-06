<?php

use App\Http\Controllers\Api\FournisseurController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CommandeController;
Route::get('/fournisseurs', [FournisseurController::class, 'index']);
Route::post('/fournisseurs', [FournisseurController::class,'store']);
Route::put('/fournisseurs/{fournisseur}',[FournisseurController::class,'update']);
Route::delete('/fournisseurs/{fournisseur}',[FournisseurController::class,'destroy']);
Route::apiResource('articles',ArticleController::class)->only(['index','store','update','destroy']);
Route::apiResource('clients',ClientController::class)->only(['index','store','update','destroy']);
Route::apiResource('commandes',CommandeController::class)->only(['index','store','update','destroy']);
