<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayslipController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salaries/{salary}/payslip', [PayslipController::class, 'show'])
    ->name('salaries.payslip')
    ->middleware('auth');
