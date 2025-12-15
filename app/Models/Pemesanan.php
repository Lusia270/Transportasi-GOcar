<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id',
        'titik_jemput',
        'titik_tujuan',
        'jarak_km',
        'tarif',
        'status'
    ];
}
