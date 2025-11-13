<?php

use App\Http\Controllers\CookieController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pzn', function () {
    return 'Hello Programmer Zaman Now!';
});

Route::redirect('/youtube', '/pzn');

Route::fallback(function () {
    return 'Ups, Halaman tidak ditemukan';
});

Route::get('/hello', function () {
    return view('hello', [
        'name' => 'Rifki Jaya Afandi'
    ]);
});

Route::get('/hello/world', function () {
    return view('hello.world', [
        'name' => 'Rifki Jaya Afandi'
    ]);
});

// Route parameter
Route::get('/products/{id}', function ($productId) {
    return 'Product ID: ' . $productId;
});

Route::get('/products/{product}/items/{item}', function ($productId, $itemId) {
    return 'Product ID: ' . $productId . ', Item ID: ' . $itemId;
});

Route::get('/controller/hello/request', [HelloController::class, 'request']);
Route::get('/controller/hello', [HelloController::class, 'hello']);

Route::get('/input/hello', [App\Http\Controllers\InputController::class, 'hello']);
Route::post('/input/hello', [App\Http\Controllers\InputController::class, 'hello']);

Route::post('/input/hello/input', [App\Http\Controllers\InputController::class, 'helloInput']);
Route::post('/input/type', [App\Http\Controllers\InputController::class, 'inputType']);
Route::post('/input/filter/only', [App\Http\Controllers\InputController::class, 'filterOnly']);
Route::post('/input/filter/except', [App\Http\Controllers\InputController::class, 'filterExcept']);
Route::post('/input/filter/merge', [App\Http\Controllers\InputController::class, 'filterMerge']);
Route::post('/file/upload', [FileController::class, 'upload']);

Route::get('/response/hello', [ResponseController::class, 'response']);
Route::get('/response/header', [ResponseController::class, 'header']);

Route::prefix('response/type')->group(function () {
    Route::get('/view', [ResponseController::class, 'responseView']);
    Route::get('/json', [ResponseController::class, 'responseJson']);
    Route::get('/file', [ResponseController::class, 'responseFile']);
    Route::get('/download', [ResponseController::class, 'responseDonwload']);
});

Route::controller(CookieController::class)->group(function () {
    Route::get('/cookie/set', 'createCookie');
    Route::get('/cookie/get', 'getCookie');
    Route::get('/cookie/clear', 'clearCookie');
});

Route::get('/redirect/to', [RedirectController::class, 'redirectTo']);
Route::get('/redirect/from', [RedirectController::class, 'redirectFrom']);
Route::get('/redirect/name', [RedirectController::class, 'redirectName']);
Route::get('/redirect/name/{name}', [RedirectController::class, 'redirectHello'])->name('redirect-hello');
Route::get('/redirect/action', [RedirectController::class, 'redirectAction']);
Route::get('/redirect/portofolio', [RedirectController::class, 'redirectAway']);

Route::get('/middleware/api', function () {
    return "OK";
})->middleware(['contoh']);

Route::get('/middleware/group', function () {
    return 'GROUP';
})->middleware('pzn');

Route::get('/form', [FormController::class, 'form']);
Route::post('/form', [FormController::class, 'submitForm']);

Route::get('/url/current', function () {
    return URL::full();
});

Route::get('/session/create', [SessionController::class, 'createSession']);
Route::get('/session/get', [SessionController::class, 'getSession']);