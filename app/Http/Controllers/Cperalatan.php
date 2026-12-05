<?php

namespace App\Http\Controllers;

use App\Models\Mperalatan;
use App\Models\Mkategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Cperalatan extends Controller
{
    public function index()
    {
        $peralatan = Mperalatan::with('kategori')->latest()->get();
        $kategori = Mkategori::all();
        return view('admin.peralatan.index', compact('peralatan', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_peralatan'    => 'required|string|max:50',
            'kategori_id'       => 'required|exists:kategori,id',
            'nama_peralatan'    => 'required|string|max:150',
            'harga_sewa_harian' => 'required|numeric|min:0',
            'stok'              => 'required|integer|min:0',
            'stok_tersedia'     => 'required|integer|min:0',
            'kondisi'           => 'required|string',
            'status'            => 'required|string',
            'deskripsi'         => 'nullable|string',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'kode_peralatan',
            'kategori_id',
            'nama_peralatan',
            'harga_sewa_harian',
            'stok',
            'stok_tersedia',
            'kondisi',
            'status',
            'deskripsi',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('peralatan', 'public');
        }

        Mperalatan::create($data);

        return redirect()->back()->with('success', 'Peralatan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_peralatan'    => 'required|string|max:50',
            'kategori_id'       => 'required|exists:kategori,id',
            'nama_peralatan'    => 'required|string|max:150',
            'harga_sewa_harian' => 'required|numeric|min:0',
            'stok'              => 'required|integer|min:0',
            'stok_tersedia'     => 'required|integer|min:0',
            'kondisi'           => 'required|string',
            'status'            => 'required|string',
            'deskripsi'         => 'nullable|string',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $peralatan = Mperalatan::findOrFail($id);

        $data = $request->only([
            'kode_peralatan',
            'kategori_id',
            'nama_peralatan',
            'harga_sewa_harian',
            'stok',
            'stok_tersedia',
            'kondisi',
            'status',
            'deskripsi',
        ]);

        if ($request->hasFile('foto')) {
            if ($peralatan->foto && Storage::disk('public')->exists($peralatan->foto)) {
                Storage::disk('public')->delete($peralatan->foto);
            }
            $data['foto'] = $request->file('foto')->store('peralatan', 'public');
        }

        $peralatan->update($data);

        return redirect()->back()->with('update', 'Peralatan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $peralatan = Mperalatan::findOrFail($id);
        if ($peralatan->foto && Storage::disk('public')->exists($peralatan->foto)) {
            Storage::disk('public')->delete($peralatan->foto);
        }
        $peralatan->delete();

        return redirect()->back()->with('delete', 'Peralatan berhasil dihapus!');
    }
}