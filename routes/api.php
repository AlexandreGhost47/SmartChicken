<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;//importe le controller pour pouvoir ecrire UserController::class
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\BlocController;
use App\Http\Controllers\BlocVaccinController;
use App\Http\Controllers\VaccinController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RolePermissionController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// les routes CRUD
Route::get('/users',[UserController::class, 'index']);//lister les users
Route::post('/users',[UserController::class, 'store']);//creer les users
Route::get('/users/{id}',[UserController::class, 'show']);//affiche un user en fonction de son id
Route::put('/users/{id}',[UserController::class, 'update']);//modifie un user
Route::delete('/users/{id}',[UserController::class, 'destroy']);//supprime un user

// pour RoleController et UserRoleController

Route::apiResource('roles', RoleController::class);

Route::get('/users/{id}/roles', [UserRoleController::class, 'index']);
Route::post('/users/{id}/roles', [UserRoleController::class, 'store']);
Route::delete('/users/{id}/roles/{roleId}', [UserRoleController::class, 'destroy']);

Route::apiResource('blocs', BlocController::class);

Route::get('/blocs/{id}/vaccins', [BlocVaccinController::class, 'index']);
Route::post('/blocs/{id}/vaccins', [BlocVaccinController::class, 'store']);
Route::delete('/blocs/{id}/vaccins/{vaccinId}', [BlocVaccinController::class, 'destroy']);

Route::apiResource('vaccins', VaccinController::class);

Route::apiResource('produits', ProduitController::class);

Route::apiResource('commandes', CommandeController::class);

Route::apiResource('commandes', CommandeController::class);
Route::apiResource('permissions', PermissionController::class);

Route::get('/roles/{id}/permissions', [RolePermissionController::class, 'index']);
Route::post('/roles/{id}/permissions', [RolePermissionController::class, 'store']);
Route::delete('/roles/{id}/permissions/{permissionId}', [RolePermissionController::class, 'destroy']);