<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pegawai;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $isOwner = Auth::guard('owner')->check();

        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $totalPegawai = $isOwner ? Pegawai::count() : null;
        $produkTerbaru = Produk::with(['kategori', 'owner', 'pegawai'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'isOwner',
            'totalProduk',
            'totalKategori',
            'totalPegawai',
            'produkTerbaru'
        ));
    }
}
