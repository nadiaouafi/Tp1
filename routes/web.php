<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AuthControllers;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ForumController;



Route::get('/', function () {
    return view('welcome');
})->name('accueil');

Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiants.index');
Route::get('/etudiants/{etudiant}', [EtudiantController::class, 'show'])->name('etudiants.show');
Route::get('/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create');

Route::get('/register', [AuthControllers::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthControllers::class, 'register'])->name('register');
Route::get('/login', [AuthControllers::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthControllers::class, 'login'])->name('login');
Route::post('/logout', [AuthControllers::class, 'logout'])->name('logout');

Route::get('/lang/{locale}', [LanguageController::class, 'switchLanguage'])->name('lang');

Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');


Route::middleware(['auth'])->group(function () {


    Route::post('/etudiants', [EtudiantController::class, 'store'])->name('etudiants.store');
    Route::get('/etudiants/{etudiant}/edit', [EtudiantController::class, 'edit'])->name('etudiants.edit');
    Route::put('/etudiants/{etudiant}', [EtudiantController::class, 'update'])->name('etudiants.update');
    Route::delete('/etudiants/{etudiant}', [EtudiantController::class, 'destroy'])->name('etudiants.destroy');



    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    Route::get('/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create');


    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{article}', [ForumController::class, 'show'])->name('forum.show');
    Route::get('/forum/{article}/edit', [ForumController::class, 'edit'])->name('forum.edit');
    Route::put('/forum/{article}', [ForumController::class, 'update'])->name('forum.update');
    Route::delete('/forum/{article}', [ForumController::class, 'destroy'])->name('forum.destroy');
});
