<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\BackendController;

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

/*Route::get('/', function () {
    return view('welcome');
});*/
//front urls
Route::get('/', [FrontController::class, 'index']);
Route::get('/publication/{categorySlug}', [FrontController::class, 'PublicationByCategory'])->name('publication-by-category');
Route::get('/publication', [FrontController::class, 'publication']);
Route::get('/categories', [FrontController::class, 'category']);
//backend urls
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dasboard', [BackendController::class, 'dashboard'])->name('dashboard');
    Route::get('/manage-user', [BackendController::class, 'manageUser'])->name('manage-user');
    Route::get('/manage-user/{id}', [BackendController::class, 'edit'])->name('edit-user');
    Route::put('/manage-user/{id}', [BackendController::class, 'updateUser'])->name('update-user');
    Route::post('/add-user', [BackendController::class, 'addUser'])->name('add-user');
    Route::get('/delete-user/{id}', [BackendController::class, 'deleteUser'])->name('delete-user');
    Route::get('/publication-list', [\App\Http\Controllers\PublicationController::class, 'publicationList'])->name('publication-list');
    Route::get('/edit-publication/{id}', [\App\Http\Controllers\PublicationController::class, 'editPublication'])->name('edit-publication');
    Route::get('/delete-publication/{id}', [\App\Http\Controllers\PublicationController::class, 'deletePublication'])->name('delete-publication');
    Route::post('/add-publication/', [\App\Http\Controllers\PublicationController::class, 'addPublication'])->name('add-publication');
    Route::put('/update-publication/{id}', [\App\Http\Controllers\PublicationController::class, 'updatePublication'])->name('update-publication');

});
//Authentication
Route::get('/home', function () {
    if (Auth::check()) {
        if(Auth::user()->role=='admin'){
            return redirect()->route('dashboard');
        }
        return redirect()->route('author-dashboard');
    }
    return redirect()->to('login');
});
Route::get('/logout', function () {
    Auth::logout();
    return redirect()->to('login');
});
