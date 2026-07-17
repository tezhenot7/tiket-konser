<!DOCTYPE html>
<html>
<head>
    <title>Tiket - {{ $ticket->id_tiket }}</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            background-color: #f8f8f8;
            color: #333;
        }
        .ticket-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: #555;
            margin: 5px 0 0;
            font-size: 16px;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .detail-item {
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .detail-item strong {
            display: block;
            color: #000;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .detail-item span {
            font-size: 16px;
            color: #333;
        }
        .qr-code {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #ccc;
        }
        .qr-code p {
            color: #555;
            font-size: 16px;
            margin-bottom: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="header">
            <h1>E-TIKET ANDA</h1>
            <p>Terima kasih atas pembelian Anda!</p>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <strong>ID Tiket:</strong>
                <span>{{ $ticket->id_tiket }}</span>
            </div>
            <div class="detail-item">
                <strong>Nama Pemesan:</strong>
                <span>{{ $ticket->nama_lengkap }}</span>
            </div>
            <div class="detail-item">
                <strong>Email:</strong>
                <span>{{ $ticket->email }}</span>
            </div>
            <div class="detail-item">
                <strong>Nomor Telepon:</strong>
                <span>{{ $ticket->nomor_telepon }}</span>
            </div>
            <div class="detail-item">
                <strong>Jenis Tiket:</strong>
                <span>{{ $ticket->jenis_tiket }}</span>
            </div>
            <div class="detail-item">
                <strong>Harga:</strong>
                <span>Rp{{ number_format($ticket->harga, 0, ',', '.') }}</span>
            </div>
            <div class="detail-item" style="grid-column: span 2;">
                <strong>Status Pembayaran:</strong>
                <span style="color: #28a745; font-weight: bold;">{{ ucfirst($ticket->status) }}</span>
            </div>
        </div>

        <div class="qr-code">
            <p>Tunjukkan QR Code ini untuk verifikasi:</p>
            {{-- QR Code will be rendered here.
                We need to use the full path for QR Code for Dompdf to render it correctly.
                The QrCode facade generates SVG or PNG, which Dompdf can handle.
            --}}
            <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(200)->generate($ticket->id_tiket)) !!} ">
        </div>

        <div class="footer">
            <p>Harap simpan tiket ini dengan baik.</p>
        </div>
    </div>
</body>
</html>