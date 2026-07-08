<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_cust',
        'tanggal',
        'total'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_cust');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }
}