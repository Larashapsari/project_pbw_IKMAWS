<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_owner',
        'id_pegawai',
        'id_kategori',
        'nama_produk',
        'harga',
        'deskripsi',
        'gambar_produk'
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'id_owner');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    /**
     * Nama pihak yang menambahkan produk ini (owner atau pegawai).
     */
    public function getDitambahkanOlehAttribute(): string
    {
        if ($this->owner) {
            return $this->owner->nama_owner.' (Owner)';
        }

        if ($this->pegawai) {
            return $this->pegawai->nama_pegawai.' (Pegawai)';
        }

        return '-';
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk');
    }
}