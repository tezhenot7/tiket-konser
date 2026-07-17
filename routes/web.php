<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register-ticket', [TicketController::class, 'registerTicket']);
Route::get('/payment/{ticket}/summary', [TicketController::class, 'showPaymentPage'])->name('showPaymentPage');
Route::post('/payment/{ticket}/initiate', [TicketController::class, 'initiateMidtransSnap'])->name('initiateMidtransSnap');
Route::get('/payment/success', [TicketController::class, 'paymentSuccess'])->name('paymentSuccess');
Route::get('/payment/pending', [TicketController::class, 'paymentPending'])->name('paymentPending');
Route::get('/payment/error', [TicketController::class, 'paymentError'])->name('paymentError');
Route::post('/midtrans-notification', [TicketController::class, 'midtransNotification']);
Route::post('/payment/{ticket}/simulate-success', [TicketController::class, 'simulateSuccess'])->name('simulateSuccess');
Route::get('/ticket/{ticket}/download', [TicketController::class, 'downloadTicket'])->name('downloadTicket');
