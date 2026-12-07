<?php

use App\Docs;
use Illuminate\Support\Facades\Route;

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

Route::view('/', 'welcome')->name('welcome');
Route::view('/compare', 'compare')->name('compare');

Route::get('/llms.txt', function () {
    return response()->view('llms', headers: ['Content-Type' => 'text/plain; charset=UTF-8']);
});

Route::get('/docs/{page}.md', function (string $page) {
    $markdown = (new Docs($page))->markdown();

    return response($markdown, headers: ['Content-Type' => 'text/markdown; charset=UTF-8']);
})->where('page', '[a-z0-9-]+');

Route::get('/docs/{page?}', function (string $page = 'index') {
    return (new Docs($page))->view('docs');
})->where('page', '(.*)');
