<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Initiating Payment</title>
        <style>
            body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f0f2f5; color: #333; }
            .loading-text { font-size: 1.2em; text-align: center; }
        </style>
    </head>
    <body>
        <div class="loading-text">Memuat halaman pembayaran Midtrans...</div>

        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script type="text/javascript">
            window.onload = function() {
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
                        alert('You closed the payment popup without finishing the payment. Please complete your payment.');
                        // Redirect back to the summary page or a cancelled page
                        window.location.href = '/payment/{{ $ticket->id }}/summary'; // Assuming a summary route exists
                    }
                });
            };
        </script>
    </body>
</html>