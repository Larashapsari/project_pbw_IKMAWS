<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->orderBy('created_at', 'desc')->get();
        return view('produk', compact('produk'));
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
$related = Produk::with('kategori')
    ->where('id_produk', '!=', $id)
    ->where('id_kategori', $produk->id_kategori)
    ->take(2)
    ->get();
        return view('detail_produk', compact('produk', 'related'));
    }
}

