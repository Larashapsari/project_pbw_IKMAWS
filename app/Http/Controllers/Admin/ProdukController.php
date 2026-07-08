<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'pegawai'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.form', [
            'kategori' => $kategori,
            'produk' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, true);

        $data['gambar_produk'] = $request->file('gambar_produk')->store('produk', 'public');

        // Catat siapa yang menambahkan produk ini
        if (Auth::guard('pegawai')->check()) {
            $data['id_pegawai'] = Auth::guard('pegawai')->id();
        } elseif (Auth::guard('owner')->check()) {
            $data['id_owner'] = Auth::guard('owner')->id();
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.form', compact('produk', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $data = $this->validateData($request);

        if ($request->hasFile('gambar_produk')) {
            if ($produk->gambar_produk) {
                Storage::disk('public')->delete($produk->gambar_produk);
            }
            $data['gambar_produk'] = $request->file('gambar_produk')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar_produk) {
            Storage::disk('public')->delete($produk->gambar_produk);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateData(Request $request, bool $isCreate = false): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'id_kategori' => ['required', 'exists:kategoris,id_kategori'],
            'deskripsi' => ['required', 'string'],
            'gambar_produk' => [$isCreate ? 'required' : 'nullable', 'image', 'max:4096'],
        ]);
    }
}