<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_tiket',
        'nama_lengkap',
        'nomor_telepon',
        'email',
        'jenis_tiket',
        'harga',
        'total_pembayaran',
        'status',
    ];
}
