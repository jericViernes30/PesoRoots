<?php

use App\Http\Controllers\FamilyMemberController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::resource('family-members', FamilyMemberController::class)->only(['index', 'store']);
Route::view('/income', 'income.index')->name('income.index');
Route::view('/expenses', 'expenses.index')->name('expenses.index');
Route::view('/savings', 'savings.index')->name('savings.index');
Route::view('/debts-and-loans', 'debts.index')->name('debts.index');
Route::view('/reports', 'reports.index')->name('reports.index');
