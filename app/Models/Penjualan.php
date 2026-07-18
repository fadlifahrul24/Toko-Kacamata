<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'id_kacamata',
        'tanggal_transaksi',
        'jumlah_beli',
        'total_harga',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'jumlah_beli' => 'integer',
        'total_harga' => 'integer',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function kacamata(): BelongsTo
    {
        return $this->belongsTo(Kacamata::class, 'id_kacamata', 'id_kacamata');
    }
}
