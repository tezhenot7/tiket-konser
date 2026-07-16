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
                flex-direction: column;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background-color: #f0f2f5;
                margin: 0;
                padding: 20px;
            }
            .section {
                background-color: #ffffff;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                max-width: 600px;
                width: 100%;
                margin-bottom: 20px;
            }
            h1, h2 {
                text-align: center;
                color: #333333;
                margin-bottom: 20px;
            }
            .concert-info {
                text-align: center;
                margin-bottom: 30px;
            }
            .concert-info p {
                color: #555555;
                line-height: 1.6;
            }
            .register-button {
                display: block;
                width: fit-content;
                margin: 0 auto;
                padding: 12px 25px;
                background-color: #28a745;
                color: #ffffff;
                border: none;
                border-radius: 4px;
                font-size: 18px;
                cursor: pointer;
                transition: background-color 0.3s ease;
                text-decoration: none;
            }
            .register-button:hover {
                background-color: #218838;
            }
            .form-group {
                margin-bottom: 20px;
            }
            label {
                display: block;
                margin-bottom: 8px;
                color: #555555;
                font-weight: bold;
            }
            input[type="text"],
            input[type="email"],
            select {
                width: 100%;
                padding: 10px;
                border: 1px solid #cccccc;
                border-radius: 4px;
                box-sizing: border-box;
                font-size: 16px;
            }
            button[type="submit"] {
                width: 100%;
                padding: 12px;
                background-color: #007bff;
                color: #ffffff;
                border: none;
                border-radius: 4px;
                font-size: 18px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }
            button[type="submit"]:hover {
                background-color: #0056b3;
            }
            .note {
                font-size: 0.9em;
                color: #777;
                margin-top: 10px;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="section" id="home-section">
            <h2>Halaman Home</h2>
            <div class="concert-info">
                <p><strong>Konser Musik Fantastis Tahun 2026!</strong></p>
                <p>Saksikan penampilan terbaik dari artis-artis papan atas.</p>
                <p>Tanggal: 25 Desember 2026</p>
                <p>Lokasi: Stadion Gelora Merdeka</p>
            </div>
            <a href="#register-form-section" class="register-button">Register/Pesan Tiket</a>
        </div>

        <div class="section" id="register-form-section">
            <h2>Form Register</h2>
            <form action="/register-ticket" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="text" id="telepon" name="telepon" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="kategori_tempat_duduk">Pilihan Tempat Duduk</label>
                    <select id="kategori_tempat_duduk" name="kategori_tempat_duduk" required>
                        <option value="">Pilih Kategori</option>
                        <option value="VIP-500000">VIP – Rp500.000</option>
                        <option value="Regular Kanan-150000">Regular Kanan – Rp150.000</option>
                        <option value="Regular Kiri-150000">Regular Kiri – Rp150.000</option>
                        <option value="Tengah-200000">Tengah – Rp200.000</option>
                        <option value="Bawah Panggung-350000">Bawah Panggung – Rp350.000</option>
                    </select>
                </div>
                <button type="submit">Pesan Tiket</button>
            </form>
            <p class="note">ID Tiket akan dibuat otomatis oleh sistem.</p>
        </div>
    </body>
</html>