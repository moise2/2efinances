<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AproposController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('pages/singleblog');
// });




Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/portfolio', [PortfolioController::class, 'index']);
Route::get('/apropos', [AproposController::class, 'index']);


Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');
Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.send');;


Route::get('/articles', [BlogController::class, 'index'])->name('articles.index');
Route::get('/article/{id}', [BlogController::class, 'show'])->name('article.show');
Route::post('/article/{id}/commentaire', [BlogController::class, 'ajouterCommentaire'])->name('commentaire.ajouter');
Route::post('/article/{id}/like', [BlogController::class, 'likeArticle'])->name('article.like');
Route::post('/abonne', [BlogController::class, 'ajouterAbonne'])->name('abonne.ajouter');


Route::get('/notifications/active', [NotificationController::class, 'getActiveNotification']);
// Route::post('/like', [LikeController::class, 'toggleLike'])->middleware('auth');

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

