<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} - Payment Status</title>

        <style>
            body {
                font-family: sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background-color: #f0f2f5;
                padding: 20px;
            }
            .container {
                background-color: #ffffff;
                padding: 40px;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                max-width: 500px;
                width: 100%;
                text-align: center;
            }
            h1 {
                margin-bottom: 20px;
            }
            .status-success h1 {
                color: #28a745;
            }
            .status-pending h1 {
                color: #ffc107;
            }
            .status-error h1 {
                color: #dc3545;
            }
            p {
                color: #555555;
                margin-bottom: 10px;
                line-height: 1.6;
            }
            .details {
                margin-top: 30px;
                border-top: 1px solid #eeeeee;
                padding-top: 20px;
            }
            .back-home {
                display: inline-block;
                margin-top: 30px;
                padding: 10px 20px;
                background-color: #007bff;
                color: #ffffff;
                text-decoration: none;
                border-radius: 4px;
                transition: background-color 0.3s ease;
            }
            .back-home:hover {
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="container status-{{ $status }}">
             @if($status == 'success')
    <h1>Pembayaran Berhasil!</h1>
    <p>Terima kasih! Tiket Anda telah berhasil dibuat.</p>
    
    <div class="ticket-display">
        @include('ticket', ['ticket' => $ticket, 'qrCode' => $qrCode])
    </div>

    <div class="actions">
        <a href="{{ route('downloadTicket', $ticket) }}" class="button download">Unduh Tiket (PDF)</a>
        <button onclick="window.print()" class="button print">Cetak Tiket</button>
    </div>

@elseif($status == 'pending')
    <h1>Pembayaran Pending</h1>
    <p>Pembayaran Anda sedang menunggu konfirmasi. Kami akan memberitahu Anda setelah pembayaran selesai.</p>

@else
    <h1>Pembayaran Gagal</h1>
    <p>Maaf, terjadi kesalahan saat memproses pembayaran Anda. Silakan coba lagi nanti.</p>
@endif

<a href="/" class="back-home">Kembali ke Beranda</a>

        </div>
    </body>
</html>