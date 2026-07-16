<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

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
                color: #333333;
                margin-bottom: 30px;
            }
            .payment-details {
                text-align: left;
                margin-bottom: 30px;
                border: 1px solid #eeeeee;
                padding: 20px;
                border-radius: 5px;
            }
            .payment-details p {
                margin-bottom: 10px;
                color: #555555;
                font-size: 16px;
            }
            .payment-details p strong {
                color: #333333;
            }
            .payment-button {
                width: 100%;
                padding: 12px;
                background-color: #28a745;
                color: #ffffff;
                border: none;
                border-radius: 4px;
                font-size: 18px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }
            .payment-button:hover {
                background-color: #218838;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Halaman Pembayaran</h1>

            <div class="payment-details">
                <p><strong>ID Tiket:</strong> {{ $ticket->id_tiket }}</p>
                <p><strong>Nama Pemesan:</strong> {{ $ticket->nama_lengkap }}</p>
                <p><strong>Jenis Tiket:</strong> {{ $ticket->jenis_tiket }}</p>
                <p><strong>Harga:</strong> Rp{{ number_format($ticket->harga, 0, ',', '.') }}</p>
                <p><strong>Total Pembayaran:</strong> Rp{{ number_format($ticket->total_pembayaran, 0, ',', '.') }}</p>
            </div>

            <button id="pay-button" class="payment-button">Lanjut Pembayaran</button>
        </div>

        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script type="text/javascript">
            document.getElementById('pay-button').onclick = function(){
                snap.pay('{{ $snapToken }}', {
                    onSuccess: function(result){
                        alert("Payment success!");
                        console.log(result);
                        window.location.href = '/payment/success?order_id=' + result.order_id + '&status_code=' + result.status_code + '&transaction_status=' + result.transaction_status;
                    },
                    onPending: function(result){
                        alert("Payment pending!");
                        console.log(result);
                        window.location.href = '/payment/pending?order_id=' + result.order_id + '&status_code=' + result.status_code + '&transaction_status=' + result.transaction_status;
                    },
                    onError: function(result){
                        alert("Payment error!");
                        console.log(result);
                        window.location.href = '/payment/error?order_id=' + result.order_id + '&status_code=' + result.status_code + '&transaction_status=' + result.transaction_status;
                    },
                    onClose: function(){
                        alert('you closed the popup without finishing the payment');
                        // Optionally redirect to a cancelled page or do nothing
                        // window.location.href = '/payment/cancel?order_id={{ $ticket->id_tiket }}';
                    }
                });
            };
        </script>
    </body>
</html>
