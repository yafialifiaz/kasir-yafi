<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Penjualan;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'NamaPelanggan',
        'Alamat',
        'NomorTelepon',
    ];

    // public function penjualans()
    // {
    //     return $this->hasMany(Penjualan::class, 'PelangganID');
    // }
}
