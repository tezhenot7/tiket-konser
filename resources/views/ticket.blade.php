<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tiket Konser</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; color: #333; }
        .ticket-container { border: 2px dashed #555; padding: 20px; max-width: 600px; margin: auto; background: #f9f9f9; }
        .header { text-align: center; border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; color: #d9534f; }
        .details-table { width: 100%; border-collapse: collapse; }
        .details-table td { padding: 8px; border-bottom: 1px solid #eee; }
        .details-table td:first-child { font-weight: bold; color: #555; width: 150px; }
        .qr-code { text-align: center; margin-top: 20px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="header">
            <h1>E-Tiket Konser</h1>
        </div>
        <table class="details-table">
            <tr>
                <td>ID Tiket:</td>
                <td>{{ $ticket->id_tiket }}</td>
            </tr>
            <tr>
                <td>Nama Pemesan:</td>
                <td>{{ $ticket->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Email:</td>
                <td>{{ $ticket->email }}</td>
            </tr>
            <tr>
                <td>Nomor Telepon:</td>
                <td>{{ $ticket->nomor_telepon }}</td>
            </tr>
            <tr>
                <td>Jenis Tempat Duduk:</td>
                <td>{{ $ticket->jenis_tiket }}</td>
            </tr>
            <tr>
                <td>Harga:</td>
                <td>Rp{{ number_format($ticket->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Status Pembayaran:</td>
                <td style="color: green; font-weight: bold;">{{ ucfirst($ticket->status) }}</td>
            </tr>
        </table>
        <div class="qr-code">
            {!! $qrCode !!}
            <p>Pindai untuk validasi</p>
        </div>
        <div class="footer">
            <p>Terima kasih telah melakukan pembelian. Harap tunjukkan tiket ini saat memasuki area konser.</p>
        </div>
    </div>
</body>
</html>
