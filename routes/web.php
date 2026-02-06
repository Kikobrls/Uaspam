<?php

use App\Http\Controllers\PayslipController;
use Illuminate\Support\Facades\Route;

Route::get('/salaries/{salary}/payslip', [PayslipController::class, 'show'])->middleware('auth')->name('salaries.payslip');

Route::get('/', function () {
    return view('welcome');
});
