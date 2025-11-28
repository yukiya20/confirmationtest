<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect('/contact');
});

/* ----------------------------
    お問い合わせフォーム
---------------------------- */
Route::get('/', [ContactController::class, 'index'])->name('contact.index');        // 入力画面
Route::post('/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');  // 確認
Route::post('/thanks', [ContactController::class, 'store'])->name('contact.store');       // 完了

/* ----------------------------
    管理画面（認証必須）
---------------------------- */
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');        // 一覧
    Route::get('/search', [AdminController::class, 'search'])->name('admin.search');  // 検索
    Route::get('/reset', [AdminController::class, 'reset'])->name('admin.reset');    //リセット
    Route::delete('/delete/{id}', [AdminController::class, 'delete'])->name('admin.delete'); //削除
    Route::get('/export', [AdminController::class, 'export'])->name('admin.export');  //エクスポート
});