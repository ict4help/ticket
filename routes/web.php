<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    //Dashboard
    Route::resource('dashboard', 'App\Http\Controllers\DashboardsController');

    //User
    Route::resource('user', 'App\Http\Controllers\UsersController');

    //Email
    Route::post('/emails/fetch', function () {Artisan::call('tickets:fetch-emails'); return back()->with('success', 'Fetch emails executed.');})->name('emails.fetch');

    Route::post('/emails/send', function () {Artisan::call('mail:process-queue'); return back()->with('success', 'Mail queue executed.');})->name('emails.send');

    //Ticket
    Route::resource('ticket', 'App\Http\Controllers\TicketsController');

    //Article
    Route::resource('article', 'App\Http\Controllers\ArticlesController');
    Route::post('/article/{article}/send', [App\Http\Controllers\ArticlesController::class, 'send'])->name('article.send');

    //Attachment
    Route::resource('attachment', 'App\Http\Controllers\AttachmentsController');

    //UserAction
    Route::resource('useraction', 'App\Http\Controllers\UserActionsController');
    Route::post('useraction_mass_destroy', ['uses' => 'App\Http\Controllers\UserActionsController@massDestroy', 'as' => 'useraction.mass_destroy']);
    Route::get('useraction_deleteall', [App\Http\Controllers\UserActionsController::class, 'DeleteAll'])->name('useraction.DeleteAll');

    Route::post('cleanup', function () {abort_unless(auth()->user()->role == 'Admin', 403); Artisan::call('optimize:clear'); return back()->with('success', 'Laravel cache cleared successfully.');})->name('artisan.cleanup');
});

require __DIR__.'/auth.php';
