<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kacamata extends Model
{
    protected $table = 'kacamata';
    protected $primaryKey = 'id_kacamata';
    public $timestamps = false;

    protected $fillable = [
        'merk',
        'jenis',
        'harga',
    ];

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'id_kacamata', 'id_kacamata');
    }
}
