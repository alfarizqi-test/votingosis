<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Voter\VoteController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Admin\AuthAdminController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Voter\AuthVoterController;

Route::get('/', function () {
    return view('index');
});

Route::get('/admin/login', [AuthAdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthAdminController::class, 'login'])->name('admin.login.store');
Route::post('/admin/logout', [AuthAdminController::class, 'logout'])->name('admin.logout');

Route::get('/voter/login', [AuthVoterController::class, 'showLogin'])->name('voter.login');
Route::post('/voter/login', [AuthVoterController::class, 'login'])->name('voter.login.store');
Route::post('/voter/logout', [AuthVoterController::class, 'logout'])->name('voter.logout');


Route::middleware('admin')->group(function() {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('admin/candidates', [CandidateController::class, 'index'])->name('admin.candidates'); 
    Route::get('admin/candidates/create', [CandidateController::class, 'create'])->name('admin.candidates.create'); 
    Route::post('admin/candidates/create', [CandidateController::class, 'store'])->name('admin.candidates.store'); 
    Route::get('admin/candidates/edit/{candidate}', [CandidateController::class, 'edit'])->name('admin.candidates.edit'); 
    Route::put('admin/candidates/edit{candidate}', [CandidateController::class, 'update'])->name('admin.candidates.update'); 
    Route::delete('admin/candidates/delete/{candidate}', [CandidateController::class, 'destroy'])->name('admin.candidates.destroy'); 

    Route::get('/admin/voters', [VoterController::class, 'index'])->name('admin.voters');
    Route::get('/admin/voters/create', [VoterController::class, 'create'])->name('admin.voters.create');
    Route::post('/admin/voters/create', [VoterController::class, 'store'])->name('admin.voters.store');
    Route::delete('/admin/voters/delete/{voter}', [VoterController::class, 'destroy'])->name('admin.voters.destroy');
});

Route::middleware('voter:{nis}')->group(function() {
    Route::get('/voter/dashboard/{nis}', [VoteController::class, 'index'])->name('voter.dashboard');
    Route::post('/voter/dashboard/{candidate}/vote', [VoteController::class, 'store'])->name('voter.store');
    
});