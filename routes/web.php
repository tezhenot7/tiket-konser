<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register-ticket', [TicketController::class, 'registerTicket']);
Route::get('/payment/{ticket}', [TicketController::class, 'showPaymentPage'])->name('showPaymentPage');
Route::get('/payment/success', [TicketController::class, 'paymentSuccess'])->name('paymentSuccess');
Route::get('/payment/pending', [TicketController::class, 'paymentPending'])->name('paymentPending');
Route::get('/payment/error', [TicketController::class, 'paymentError'])->name('paymentError');
Route::post('/midtrans-notification', [TicketController::class, 'midtransNotification']);
