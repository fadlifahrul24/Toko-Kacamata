<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model {
    protected $table = 'sales_data';
    public $timestamps = false; // Karena tabel dibuat secara manual
    protected $guarded = [];
}