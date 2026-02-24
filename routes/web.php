<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaticPages\ContactUsController;

Route::get('/', function () {
    return view('test');
});

Route::get('/contact-us-test', function () {
    return view('static_pages/index');
});

// Using controller
Route::get('/contact-us', [ContactUsController::class, 'index'])
->name('static.contact-us');

Route::get('/thank-you', [ContactUsController::class, 'thankyou'])
    ->name('static.thankyou');
