<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::withCount('produk')->orderBy('nama_pegawai')->get();

        return view('admin.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('admin.pegawai.form', ['pegawai' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pegawai' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:pegawais,email'],
        ]);

        Pegawai::create([
            'nama_pegawai' => $data['nama_pegawai'],
            'email' => $data['email'],
        ]);

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai berhasil dibuat.');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        return view('admin.pegawai.form', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $data = $request->validate([
            'nama_pegawai' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:pegawais,email,'.$pegawai->id_pegawai.',id_pegawai'],
        ]);

        $pegawai->nama_pegawai = $data['nama_pegawai'];
        $pegawai->email = $data['email'];

        $pegawai->save();

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai berhasil dihapus.');
    }
}
