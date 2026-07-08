<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'id_cust';

    protected $fillable = [
        'nama_cust',
        'alamat_cust',
        'telp_cust'
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_cust');
    }
}