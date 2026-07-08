<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Kategori extends Model
{
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'gambar_kategori'
    ];

    public function getGambarKategoriUrlAttribute(): ?string
    {
        $disk = Storage::disk('public');

        if ($this->gambar_kategori && $disk->exists($this->gambar_kategori)) {
            $size = $disk->size($this->gambar_kategori);
            if ($size > 100) {
                return asset('storage/'.$this->gambar_kategori);
            }
        }

        $fallbackPath = 'kategori/'.$this->gambar_kategori;
        if ($this->gambar_kategori && $disk->exists($fallbackPath)) {
            $size = $disk->size($fallbackPath);
            if ($size > 100) {
                return asset('storage/'.$fallbackPath);
            }
        }

        $fallbacks = [
            'Produk Pintu' => 'produk/pintu1.jpeg',
            'Produk Jendela' => 'produk/jendela1.jpeg',
            'Kusen' => 'produk/kusen1.jpeg',
        ];

        if (isset($fallbacks[$this->nama_kategori]) && $disk->exists($fallbacks[$this->nama_kategori])) {
            return asset('storage/'.$fallbacks[$this->nama_kategori]);
        }

        return null;
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}