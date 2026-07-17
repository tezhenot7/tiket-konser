<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Ticket;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log; // Import Log facade

class TicketController extends Controller
{
    public function __construct()
    {
        // Set your Merchant Server Key
        Config::$serverKey = config('services.midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment
        Config::$isProduction = config('services.midtrans.is_production');
        // Set sanitization on (default)
        Config::$isSanitized = true;
        // Set 3DS authentication on (default)
        Config::$is3ds = true;
    }

    public function registerTicket(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'kategori_tempat_duduk' => 'required|string',
        ]);

        // Parse category and price
        list($jenis_tiket, $harga) = explode('-', $request->kategori_tempat_duduk);
        $harga = (int)$harga;

        // Generate unique ticket ID
        $id_tiket = 'TKT-' . date('Y') . '-' . strtoupper(Str::random(5));

        // Create ticket record
        $ticket = Ticket::create([
            'id_tiket' => $id_tiket,
            'nama_lengkap' => $request->nama,
            'nomor_telepon' => $request->telepon,
            'email' => $request->email,
            'jenis_tiket' => $jenis_tiket,
            'harga' => $harga,
            'total_pembayaran' => $harga, // For now, total payment is just the ticket price
            'status' => 'pending', // Menunggu Pembayaran
        ]);

        return redirect()->route('showPaymentPage', $ticket);
    }

    public function showPaymentPage(Ticket $ticket)
    {
        return view('payment_summary', compact('ticket'));
    }

    public function initiateMidtransSnap(Ticket $ticket)
    {
        // Prepare Midtrans transaction details
        $params = array(
            'transaction_details' => array(
                'order_id' => $ticket->id_tiket,
                'gross_amount' => $ticket->total_pembayaran,
            ),
            'customer_details' => array(
                'first_name' => $ticket->nama_lengkap,
                'email' => $ticket->email,
                'phone' => $ticket->nomor_telepon,
            ),
            'item_details' => [
                [
                    'id' => $ticket->id_tiket,
                    'price' => $ticket->harga,
                    'quantity' => 1,
                    'name' => $ticket->jenis_tiket,
                ]
            ]
        );

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat halaman pembayaran. Silakan coba lagi.');
        }

        return view('payment', compact('ticket', 'snapToken'));
    }

    public function paymentSuccess(Request $request)
    {
        $orderId = $request->query('order_id');
        $statusCode = $request->query('status_code');
        $transactionStatus = $request->query('transaction_status');

        $ticket = Ticket::where('id_tiket', $orderId)->first();

        return view('payment-status', ['status' => 'success', 'ticket' => $ticket]);
    }

    public function paymentPending(Request $request)
    {
        $orderId = $request->query('order_id');
        $statusCode = $request->query('status_code');
        $transactionStatus = $request->query('transaction_status');

        $ticket = Ticket::where('id_tiket', $orderId)->first();

        return redirect()->route('showVaConfirmation', ['ticket' => $ticket->id]);
    }


    public function showVaConfirmationPage(Ticket $ticket)
    {
        return view('va_confirmation', compact('ticket'));
    }

    public function processVaConfirmation(Request $request, Ticket $ticket)
    {
        $request->validate(['va_input' => 'required|string']);

        $isCorrect = false;
        if ($ticket->va_number && $request->va_input === $ticket->va_number) {
            $isCorrect = true;
        } elseif ($ticket->bill_key && $request->va_input === $ticket->bill_key) {
            $isCorrect = true;
        }

        if ($isCorrect) {
            $ticket->status = 'paid';
            $ticket->save();
            return redirect()->route('paymentSuccess', [
                'order_id' => $ticket->id_tiket,
                'status_code' => '200',
                'transaction_status' => 'settlement'
            ]);
        }

        return back()->with('error', 'Nomor Virtual Account atau Bill Key yang Anda masukkan salah. Silakan coba lagi.');
    }

    public function paymentError(Request $request)
    {
        $orderId = $request->query('order_id');
        $statusCode = $request->query('status_code');
        $transactionStatus = $request->query('transaction_status');

        $ticket = Ticket::where('id_tiket', $orderId)->first();

        return view('payment-status', ['status' => 'error', 'ticket' => $ticket]);
    }

    public function midtransNotification(Request $request)
    {
        Log::info('Midtrans Notification received', $request->all());

        $notif = new Notification();
        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $orderId = $notif->order_id;
        $fraud = $notif->fraud_status;

        $ticket = Ticket::where('id_tiket', $orderId)->first();

        if (!$ticket) {
            Log::warning('Midtrans Notification: Ticket not found for order_id ' . $orderId);
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if($fraud == 'challenge') {
                    $ticket->status = 'challenge';
                } else {
                    $ticket->status = 'paid';
                }
            }
        } else if ($transaction == 'settlement') {
            $ticket->status = 'paid';
        } else if ($transaction == 'pending') {
            $ticket->status = 'pending';
        } else if ($transaction == 'deny') {
            $ticket->status = 'failed';
        } else if ($transaction == 'expire') {
            $ticket->status = 'expired';
        } else if ($transaction == 'cancel') {
            $ticket->status = 'cancelled';
        }

        $ticket->save();
        Log::info('Midtrans Notification: Ticket status updated to ' . $ticket->status . ' for order_id ' . $orderId);
        return response()->json(['message' => 'Notification processed successfully']);
    }
}