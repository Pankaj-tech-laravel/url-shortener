<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\{DownloadController,UrlListingController};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Short URLs (create only for Admin/Member)
    Route::post('/short-urls', [ShortUrlController::class, 'store'])->name('short-urls.store');

    // Invitations
    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');

     Route::get(
        '/companies',
        [CompanyController::class,'index']
    )->name('companies.index');

    Route::get(
        '/team-members',
        [TeamMemberController::class,'index']
    )->name('team-members.index');

    Route::get(
        '/urls',
        [UrlListingController::class,'index']
    )->name('urls.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public accept invitation + redirect
Route::get('/invitations/accept/{token}', [InvitationController::class, 'accept'])->name('invitations.accept');
Route::post('/invitations/accept/{token}', [InvitationController::class, 'complete'])->name('invitations.complete');


Route::get('/download', [DownloadController::class, 'create'])->name('download.create');

// Public short redirect
Route::get('/s/{code}', RedirectController::class)->name('short.redirect');


require __DIR__ . '/auth.php';