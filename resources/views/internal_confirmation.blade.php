<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f7f6;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .details {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 20px;
            margin-top: 30px;
            text-align: left;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.1em;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Konfirmasi Pembayaran Internal</h1>
        <p>Ini adalah halaman simulasi untuk menandai pembayaran sebagai berhasil.</p>

        @if ($ticket)
            <div class="details">
                <p><strong>ID Tiket:</strong> {{ $ticket->id_tiket }}</p>
                <p><strong>Nama Pemesan:</strong> {{ $ticket->nama_lengkap }}</p>
                <p><strong>Total Pembayaran:</strong> Rp{{ number_format($ticket->total_pembayaran, 0, ',', '.') }}</p>
            </div>

            <form action="{{ route('simulateSuccess', $ticket->id) }}" method="POST">
                @csrf
                <button type="submit" class="button">Simulasikan Pembayaran Berhasil</button>
            </form>
        @else
            <p>Tiket tidak ditemukan.</p>
        @endif
    </div>
</body>
</html>
