<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SchoolController;

// Default homepage
Route::get('/', function () {
    return view('welcome');
});

// Separate routes for each page/view
Route::get('/airports', function () {
    return view('airports');
});

Route::get('/company', function () {
    return view('company');
});

Route::get('/schools', function () {
    return view('schools');
});
