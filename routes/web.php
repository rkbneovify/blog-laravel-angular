<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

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

// Route::get('/x', function () {
//     return view('welcome');
// });


// Route::get('/{any}', function () {
//     return view('angular');
// })->where('any', '.*');

Route::get('/{any}', function () {
    $path = public_path('index.html');
    if (!File::exists($path)) {
        abort(404);
    }
    return Response::file($path);
})->where('any', '^(?!api|.*\.(js|css|png|jpg|jpeg|gif|ico|svg|json)$).*');

