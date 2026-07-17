<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Berhasil Dibuat</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #fff !important;
            }
            .ticket-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="container mx-auto p-4">
        <div class="bg-white shadow-lg rounded-lg p-8 max-w-2xl mx-auto ticket-card">
            <div class="text-center mb-8">
                <svg class="mx-auto h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z" />
                </svg>
                <h1 class="text-3xl font-bold text-gray-800 mt-4">Tiket Berhasil Dibuat!</h1>
                <p class="text-gray-600 mt-2">Pembayaran Anda telah berhasil dan tiket Anda siap.</p>
            </div>

            <div class="border-t border-b border-gray-200 py-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                    <div>
                        <p class="text-sm font-medium text-gray-500">ID Tiket:</p>
                        <p class="text-lg font-semibold">{{ $ticket->id_tiket }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Nama Pemesan:</p>
                        <p class="text-lg">{{ $ticket->nama_lengkap }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Email:</p>
                        <p class="text-lg">{{ $ticket->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Nomor Telepon:</p>
                        <p class="text-lg">{{ $ticket->nomor_telepon }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Jenis Tempat Duduk:</p>
                        <p class="text-lg">{{ $ticket->jenis_tiket }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Harga:</p>
                        <p class="text-lg">Rp{{ number_format($ticket->harga, 0, ',', '.') }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm font-medium text-gray-500">Status Pembayaran:</p>
                        <p class="text-lg font-bold text-green-600">{{ ucfirst($ticket->status) }}</p>
                    </div>
                </div>
            </div>

            <!-- QR Code -->
            <div class="text-center mb-8">
                <p class="text-gray-600 mb-4">Tunjukkan QR Code ini untuk masuk ke acara:</p>
                <div class="mx-auto">
                    {!! QrCode::size(200)->generate($ticket->id_tiket) !!}
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-center space-y-4 md:space-y-0 md:space-x-4 no-print">
                <a href="{{ url('/') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    Kembali ke Beranda
                </a>
                <button onclick="window.print()" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    Cetak Tiket
                </button>
                <a href="{{ route('downloadTicketPdf', $ticket->id_tiket) }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    Unduh Tiket (PDF)
                </a>
            </div>
        </div>
    </div>
</body>
</html>
