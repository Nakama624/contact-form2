<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\CategoryController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [TodoController::class, 'index']);

// 保存する
Route::POST('/todos', [TodoController::class, 'store']);


// 更新する
Route::PATCH('/todos/update', [TodoController::class, 'update']);


// 削除する
Route::DELETE('/todos/delete', [TodoController::class, 'destroy']);

// 検索する
Route::get('/todos/search', [TodoController::class, 'search']);






// // カテゴリー一覧を表示
Route::get('/categories', [CategoryController::class, 'index']);

// カテゴリを保存する
Route::POST('/categories', [CategoryController::class, 'store']);

// 更新する
Route::PATCH('/categories/update', [CategoryController::class, 'update']);

// 削除する
Route::DELETE('/categories/delete', [CategoryController::class, 'destroy']);

