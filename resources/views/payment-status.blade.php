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
                <p>Terima kasih atas pembayaran Anda. Tiket Anda sudah dikonfirmasi.</p>
            @elseif($status == 'pending')
                <h1>Pembayaran Menunggu Konfirmasi</h1>
                <p>Pembayaran Anda sedang dalam proses verifikasi. Mohon tunggu beberapa saat.</p>
            @else
                <h1>Pembayaran Gagal</h1>
                <p>Terjadi kesalahan saat memproses pembayaran Anda. Silakan coba lagi.</p>
            @endif

            @if(isset($ticket))
                <div class="details">
                    <p><strong>ID Tiket:</strong> {{ $ticket->id_tiket }}</p>
                    <p><strong>Nama Pemesan:</strong> {{ $ticket->nama_lengkap }}</p>
                    <p><strong>Jenis Tiket:</strong> {{ $ticket->jenis_tiket }}</p>
                    <p><strong>Total Pembayaran:</strong> Rp{{ number_format($ticket->total_pembayaran, 0, ',', '.') }}</p>
                    <p><strong>Status Pembayaran:</strong> {{ ucfirst($ticket->status) }}</p>
                </div>
            @endif

            <a href="/" class="back-home">Kembali ke Home</a>
        </div>
    </body>
</html>