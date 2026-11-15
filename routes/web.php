<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\Home\DepositController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Public routes for the shipment tracking site. Everything a customer can
| reach without an account: the marketing pages, tracking, and paying a
| clearance fee on a held shipment.
|
*/

require __DIR__ . '/admin/web.php';
require __DIR__ . '/admin/shipment.php';

//Front Pages Route
Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('terms', [HomePageController::class, 'terms'])->name('terms');
Route::get('privacy', [HomePageController::class, 'privacy'])->name('privacy');
Route::get('about', [HomePageController::class, 'about'])->name('about');
Route::get('contact', [HomePageController::class, 'contact'])->name('contact');
Route::get('faq', [HomePageController::class, 'faq'])->name('faq');
Route::get('order', [HomePageController::class, 'track'])->name('track-order');
Route::get('request-quote', [HomePageController::class, 'quote_request'])->name('request-quote');
Route::post('request-quote', [HomePageController::class, 'sendquote'])->name('sendquote');
Route::get('services', [HomePageController::class, 'services'])->name('services');
Route::post('trackingresult', [HomePageController::class, 'trackingresult'])->name('trackingresult');
Route::get('printnow/{trackingnumber}', [HomePageController::class, 'printnow'])->name('printnow');

// Clearance fee payment routes (shipments held at customs)
Route::get('deposits', [DepositController::class, 'showDepositForm'])->name('home.deposits');
Route::post('deposits', [DepositController::class, 'processDeposit'])->name('home.process-deposit');
Route::get('payment', [DepositController::class, 'showPaymentPage'])->name('home.payment');
Route::post('payment', [DepositController::class, 'processPaymentProof'])->name('home.process-payment');

Route::post('sendcontact', [HomePageController::class, 'sendcontact'])->name('enquiry');
