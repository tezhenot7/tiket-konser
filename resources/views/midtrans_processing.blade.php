<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Proses Pembayaran Midtrans</title>
        <style>
            body {
                font-family: sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background-color: #f0f2f5;
                padding: 20px;
                flex-direction: column;
            }
            .container {
                background-color: #ffffff;
                padding: 40px;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                max-width: 600px;
                width: 100%;
                text-align: center;
            }
            h1 {
                color: #333333;
                margin-bottom: 20px;
            }
            p {
                color: #555555;
                line-height: 1.6;
                margin-bottom: 20px;
            }
            .payment-method-info {
                text-align: left;
                margin: 20px 0;
                padding: 15px;
                background-color: #e9ecef;
                border-radius: 5px;
            }
            .payment-method-info strong {
                display: block;
                margin-bottom: 5px;
            }
            .payment-button {
                width: 100%;
                padding: 12px;
                background-color: #007bff;
                color: #ffffff;
                border: none;
                border-radius: 4px;
                font-size: 18px;
                cursor: pointer;
                transition: background-color 0.3s ease;
                text-decoration: none;
                display: block;
                margin-top: 20px;
            }
            .payment-button:hover {
                background-color: #0056b3;
            }
            .status-list {
                list-style-type: none;
                padding: 0;
                margin-top: 15px;
            }
            .status-list li {
                background-color: #f8f9fa;
                border: 1px solid #dee2e6;
                padding: 10px;
                margin-bottom: 5px;
                border-radius: 4px;
            }
            .log-link {
                margin-top: 20px;
                font-size: 0.9em;
                color: #6c757d;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Proses Pembayaran Midtrans</h1>
            <p>Silakan pilih metode pembayaran Anda melalui popup Midtrans yang akan muncul. Setelah Anda menyelesaikan pembayaran, Midtrans akan mengirimkan status transaksi kembali ke sistem kami.</p>

            <div class="payment-method-info">
                <strong>Status yang mungkin dikirimkan Midtrans:</strong>
                <ul class="status-list">
                    <li>Pending: Pembayaran Anda sedang menunggu konfirmasi.</li>
                    <li>Settlement (berhasil): Pembayaran berhasil dikonfirmasi.</li>
                    <li>Expired: Waktu pembayaran telah habis.</li>
                    <li>Cancel: Pembayaran dibatalkan.</li>
                    <li>Failed: Pembayaran gagal diproses.</li>
                </ul>
                <p>Status transaksi Anda akan diperbarui secara otomatis setelah kami menerima respons dari Midtrans.</p>
            </div>

            <a href="{{ route('initiateMidtransSnapAutomatic', $ticket) }}" class="payment-button">Lanjutkan ke Pembayaran Midtrans</a>
        </div>
        <div class="log-link">
            <p>Jika popup Midtrans tidak muncul otomatis, klik tombol di atas.</p>
        </div>
    </body>
</html>