<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Midtrans Snap JS -->
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #eef2f5;
            padding: 20px;
            color: #333;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            max-width: 550px;
            width: 100%;
            text-align: center;
            animation: slideIn 0.7s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 2.2em;
        }
        .payment-details-box {
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            text-align: left;
        }
        .payment-details-box p {
            margin: 10px 0;
            font-size: 1.1em;
            color: #555;
            display: flex;
            justify-content: space-between;
        }
        .payment-details-box p strong {
            color: #222;
        }
        .payment-details-box p span:last-child {
            font-weight: bold;
            color: #007bff;
        }
        .instructions {
            font-size: 1.1em;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .pay-button {
            background-color: #28a745;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 6px;
            font-size: 1.2em;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
        }
        .pay-button:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        .pay-button:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(40, 167, 69, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lanjutkan Pembayaran Tiket Anda</h1>
        
        <div class="payment-details-box">
            <p><strong>ID Tiket:</strong> <span>{{ $ticket->id_tiket }}</span></p>
            <p><strong>Total Pembayaran:</strong> <span>Rp{{ number_format($ticket->total_pembayaran, 0, ',', '.') }}</span></p>
            <p><strong>Status Tiket:</strong> <span>{{ ucfirst($ticket->status) }}</span></p>
        </div>

        <p class="instructions">
            Klik tombol "Bayar Sekarang" di bawah untuk memilih metode pembayaran melalui Midtrans. 
            Anda akan diarahkan ke pop-up pembayaran yang aman.
        </p>
        
        <button id="pay-button" class="pay-button">Bayar Sekarang</button>
    </div>

    <script type="text/javascript">
        // fullMidtransOrderId is not needed here as we will use result.order_id from Midtrans callback
        // const fullMidtransOrderId = "{{ $ticket->id_tiket . '-' . $ticket->id . '-' . time() }}";

        document.getElementById('pay-button').onclick = function(){
            // SnapToken has been obtained from the backend
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    /* You may add your own implementation here */
                    alert("Pembayaran berhasil!");
                    console.log(result);
                    window.location.href = "{{ route('paymentSuccess') }}?order_id=" + result.order_id + "&status_code=" + result.status_code + "&transaction_status=settlement";
                },
                onPending: function(result){
                    /* Redirect to error page or a general status page indicating payment not complete */
                    alert("Pembayaran Anda belum selesai. Silakan coba lagi atau cek status pembayaran Anda.");
                    console.log(result);
                    window.location.href = "{{ route('paymentError') }}?order_id=" + result.order_id + "&status_code=" + result.status_code + "&transaction_status=" + result.transaction_status;
                },
                onError: function(result){
                    /* You may add your own implementation here */
                    alert("Pembayaran gagal!");
                    console.log(result);
                    window.location.href = "{{ route('paymentError') }}?order_id=" + result.order_id + "&status_code=" + result.status_code + "&transaction_status=" + result.transaction_status;
                },
                onClose: function(){
                    /* You may add your own implementation here */
                    alert('Anda menutup jendela pembayaran.');
                    window.location.href = "{{ route('paymentError') }}?order_id=" + result.order_id + "&status_code=201&transaction_status=cancel"; // Assuming cancel as generic error
                }
            });
        };
    </script>
</body>
</html>