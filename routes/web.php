<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/documentation', function () {
    return view('documentation.main');
});

Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/registration-message', function () {
    return view('registration-message');
});

Route::get('/getLogo/{file}', 'App\Http\Controllers\FilesController@getLogo')->name('getLogo');
Route::get('/getIcon/{file}', 'App\Http\Controllers\FilesController@getIcon')->name('getIcon');

Route::prefix('install')->group(function() {
    Route::get('/', [App\Http\Controllers\InstallationsController::class, 'welcome'])->name('install.welcome');
    Route::get('/step', [App\Http\Controllers\InstallationsController::class, 'step'])->name('install.step');
    Route::get('/step1', [App\Http\Controllers\InstallationsController::class, 'step1'])->name('install.step1');
    Route::post('/saveStep1', [App\Http\Controllers\InstallationsController::class, 'saveStep1'])->name('install.saveStep1');
    Route::get('/step2', [App\Http\Controllers\InstallationsController::class, 'step2'])->name('install.step2');
    Route::post('/runMigration', [App\Http\Controllers\InstallationsController::class, 'runMigration'])->name('install.runMigration');
    Route::get('/step3', [App\Http\Controllers\InstallationsController::class, 'step3'])->name('install.step3');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    //Dashboard
    Route::resource('dashboard', 'App\Http\Controllers\DashboardsController');

    //User
    Route::resource('user', 'App\Http\Controllers\UsersController');
    Route::post('/user/massDestroy', [App\Http\Controllers\UsersController::class, 'massDestroy'])->name('user.massDestroy');
    Route::patch('/user/{user}/restore', [App\Http\Controllers\UsersController::class, 'restore'])->withTrashed()->name('user.restore');
    Route::get('/users', [App\Http\Controllers\UsersController::class, 'list'])->name('users.list');    

    //Setting
    Route::resource('setting', 'App\Http\Controllers\SettingsController');
    Route::post('/admin/maintenance-toggle', [App\Http\Controllers\SettingsController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');
    Route::get('/license-check', [App\Http\Controllers\SettingsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [App\Http\Controllers\SettingsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [App\Http\Controllers\SettingsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-update-cleanup', [App\Http\Controllers\SettingsController::class, 'runUpdateCleanup'])->name('run.updateCleanup');
    Route::post('/run-larave-logs', [App\Http\Controllers\SettingsController::class, 'runLaravelLogs'])->name('run.laravelLogs');
    Route::post('/run-artisan-commands', [App\Http\Controllers\SettingsController::class, 'runArtisanCommands'])->name('run.runArtisanCommands');
    Route::post('/run-all-cleanup-commands', [App\Http\Controllers\SettingsController::class, 'runAllCleanupCommands'])->name('run.runAllCleanupCommands');
    Route::get('/update/download', [App\Http\Controllers\SettingsController::class, 'downloadZip'])->name('update.download');
    Route::post('/setting/imapTest', [App\Http\Controllers\SettingsController::class, 'testImapConnection'])->name('setting.imapTest');
    Route::post('/setting/smtpTest', [App\Http\Controllers\SettingsController::class, 'testSmtpConnection'])->name('setting.smtpTest');

    //Email_Fetch
    Route::post('/emails/fetch', function (App\Services\ImapService $imap) {
        try {
            $imap->fetch();
            return back()->with('success', 'Fetch emails executed.');
        } catch (\Throwable $e) {
            Log::error($e);
            return back()->with('error', $e->getMessage());
        }
    })->name('emails.fetchAll');
    /*Route::post('/emails/fetch', function () {Artisan::call('tickets:fetch-emails'); return back()->with('success', 'Fetch emails executed.');})->name('emails.fetchAll');*/
    Route::post('/emails/send', function () {Artisan::call('mail:process-queue'); return back()->with('success', 'Mail queue executed.');})->name('emails.sendAll');    

    //Mail_Queue
    Route::resource('mailqueue', 'App\Http\Controllers\MailQueuesController');
    Route::post('/mailqueue/{article}/send', [App\Http\Controllers\MailQueuesController::class, 'send'])->name('mailqueue.sendArticle');

    //Mail_Flow
    Route::resource('mailflow', 'App\Http\Controllers\MailFlowsController');

    //Ticket
    Route::resource('ticket', 'App\Http\Controllers\TicketsController');
    Route::post('/ticket/massDestroy', [App\Http\Controllers\TicketsController::class, 'massDestroy'])->name('ticket.massDestroy');
    Route::patch('/ticket/{ticket}/restore', [App\Http\Controllers\TicketsController::class, 'restore'])->withTrashed()->name('ticket.restore');
    Route::get('/tickets', [App\Http\Controllers\TicketsController::class, 'list'])->name('tickets.list');
    Route::get('/ticket/{ticket}/lock', [App\Http\Controllers\TicketsController::class, 'openTicket'])->name('ticket.lock');
    Route::get('/ticket/{ticket}/unlock', [App\Http\Controllers\TicketsController::class, 'newTicket'])->name('ticket.unlock');
    Route::get('/ticket/{ticket}/unresolve', [App\Http\Controllers\TicketsController::class, 'unresolveTicket'])->name('ticket.unresolve');
    Route::get('/ticket/{ticket}/close', [App\Http\Controllers\TicketsController::class, 'closeTicket'])->name('ticket.close'); 
    Route::post('/ticket/{ticket}/create-customer', [App\Http\Controllers\TicketsController::class, 'createCustomer'])->name('ticket.createCustomer');    

    //Article
    Route::resource('article', 'App\Http\Controllers\ArticlesController');
    Route::post('/article/massDestroy', [App\Http\Controllers\ArticlesController::class, 'massDestroy'])->name('article.massDestroy');
    Route::patch('/article/{article}/restore', [App\Http\Controllers\ArticlesController::class, 'restore'])->withTrashed()->name('article.restore');
    Route::post('/article/{article}/send', [App\Http\Controllers\ArticlesController::class, 'send'])->name('article.send');
    Route::get('/article/{attachment}/download', [App\Http\Controllers\ArticlesController::class, 'download'])->name('attachments.download');
    // Open the Reply
    Route::get('/articles/{article}/reply', [App\Http\Controllers\ArticlesController::class, 'reply'])->name('articles.reply');
    // Save the Reply
    Route::post('/articles/{article}/reply', [App\Http\Controllers\ArticlesController::class, 'storeReply'])->name('article.storeReply');

    //Note
    Route::resource('note', 'App\Http\Controllers\ArticleNotesController');
    Route::post('/note/massDestroy', [App\Http\Controllers\ArticleNotesController::class, 'massDestroy'])->name('note.massDestroy');
    Route::patch('/note/{note}/restore', [App\Http\Controllers\ArticleNotesController::class, 'restore'])->withTrashed()->name('note.restore');

    //Attachment
    Route::resource('attachment', 'App\Http\Controllers\AttachmentsController');

    //Company
    Route::resource('company', 'App\Http\Controllers\CompaniesController');
    Route::post('/company/massDestroy', [App\Http\Controllers\CompaniesController::class, 'massDestroy'])->name('company.massDestroy');
    Route::patch('/company/{company}/restore', [App\Http\Controllers\CompaniesController::class, 'restore'])->withTrashed()->name('company.restore');

    //Department
    Route::resource('department', 'App\Http\Controllers\DepartmentsController');
    Route::post('/department/massDestroy', [App\Http\Controllers\DepartmentsController::class, 'massDestroy'])->name('department.massDestroy');
    Route::patch('/department/{department}/restore', [App\Http\Controllers\DepartmentsController::class, 'restore'])->withTrashed()->name('department.restore');

    //Filter
    Route::resource('filter', 'App\Http\Controllers\FiltersController');
    Route::get('/filterTicketMain', [App\Http\Controllers\FiltersController::class, 'indexTicket'])->name('filter.filterTicketMain');
    Route::get('/filterArticleMain', [App\Http\Controllers\FiltersController::class, 'indexArticle'])->name('filter.filterArticleMain');
    Route::get('/filterNoteMain', [App\Http\Controllers\FiltersController::class, 'indexNote'])->name('filter.filterNoteMain');
    Route::get('/filterCompanyMain', [App\Http\Controllers\FiltersController::class, 'indexCompany'])->name('filter.filterCompanyMain');
    Route::get('/filter/{filter}', [App\Http\Controllers\FiltersController::class, 'show'])->name('filter.show');
    Route::delete('/filter/{filter}', [App\Http\Controllers\FiltersController::class, 'destroy'])->name('filter.destroy');

    //UserAction
    Route::resource('useraction', 'App\Http\Controllers\UserActionsController');
    Route::post('/useraction/massDestroy', [App\Http\Controllers\UserActionsController::class, 'massDestroy'])->name('useraction.massDestroy');
    Route::post('useraction_mass_destroy', ['uses' => 'App\Http\Controllers\UserActionsController@massDestroy', 'as' => 'useraction.mass_destroy']);
    Route::get('useraction_deleteall', [App\Http\Controllers\UserActionsController::class, 'DeleteAll'])->name('useraction.DeleteAll');
    Route::get('/useraction/{userAction}/changes', [App\Http\Controllers\UserActionsController::class, 'changes'])->name('useraction.changes');

    //Artisan Commands
    // Route::post('cleanup', function () {abort_unless(auth()->user()->role == 'Admin', 403); Artisan::call('optimize:clear'); return back()->with('success', 'Laravel cache cleared successfully.');})->name('artisan.cleanup');
    Route::post('cleanup', function () {abort_unless(auth()->user()->role == 'Admin' || auth()->user()->role == 'Agent', 403); Artisan::call('optimize:clear');
        // Delete all log files
        /*foreach (File::glob(storage_path('logs/*.log')) as $log) {
            File::delete($log);
        } */ // Delete the log file
        foreach (File::glob(storage_path('logs/*.log')) as $log) {
            file_put_contents($log, ''); // Delete only the logs
        }
        return back()->with('success', 'Application cache and logs cleared successfully.');})->name('artisan.cleanup');});
    
    Route::post('keygenerate', function () {
        if (auth()->user()->isAdmin()) {
            Artisan::call('key:generate');
            Auth::guard('web')->logout();
            return redirect('/');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only Admin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('keygenerate');


require __DIR__.'/auth.php';
