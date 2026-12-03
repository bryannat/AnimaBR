<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use Illuminate\Http\Request;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/buscar', [CatalogController::class, 'search'])->name('search');
Route::get('/linha-do-tempo', [CatalogController::class, 'timeline'])->name('timeline');
Route::get('/categoria/{type}', [CatalogController::class, 'category'])->name('category');
Route::get('/categoria/{type}/{slug}', [CatalogController::class, 'detail'])->name('detail');

Route::get('/admin/animabr', [CatalogController::class, 'adminIndex'])->name('admin.catalog');
Route::post('/admin/animabr', [CatalogController::class, 'adminStore'])->name('admin.catalog.store');
Route::delete('/admin/animabr/{entry}', [CatalogController::class, 'adminDestroy'])->name('admin.catalog.destroy');
Route::get('/admin/animabr/{entry}/editar', [CatalogController::class, 'adminEdit'])->name('admin.catalog.edit');
Route::put('/admin/animabr/{entry}', [CatalogController::class, 'adminUpdate'])->name('admin.catalog.update');
Route::get('/admin/login', function () {
    return view('animabr.login');
})->name('admin.login');
Route::post('/admin/login', function (Request $request) {
    $password = (string) $request->input('password');
    $expected = env('ANIMABR_ADMIN_PASSWORD', 'animabr-admin');
    if (!hash_equals($expected, $password)) {
        return back()->withErrors(['password' => 'Senha incorreta.']);
    }
    $request->session()->put('animabr_admin', true);
    return redirect()->route('admin.catalog');
})->name('admin.login.submit');
Route::post('/admin/logout', function (Request $request) {
    $request->session()->forget('animabr_admin');
    return redirect()->route('home');
})->name('admin.logout');
