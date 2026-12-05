<?php

namespace App\Http\Controllers;

use App\Models\Mpaket;
use App\Models\Mperalatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Cpaket extends Controller
{
    public function index()
    {
        $pakets = Mpaket::orderBy('id', 'asc')->get();$peralatans = Mperalatan::where('status', 'aktif')
            ->orderBy('nama_peralatan', 'asc')
            ->get(['id', 'kode_peralatan', 'nama_peralatan', 'harga_sewa_harian']);

        return view('admin.paket.index', compact('pakets', 'peralatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_paket'           => 'required|string|max:50|unique:paket,kode_paket',
            'nama_paket'           => 'required|string|max:150',
            'harga_paket'          => 'required|numeric|min:0',
            'foto'                 => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'               => 'required|in:aktif,nonaktif',
            'deskripsi'            => 'nullable|string',
            'items'                => 'required|array|min:1',
            'items.*.peralatan_id' => 'required|exists:peralatan,id',
            'items.*.jumlah'       => 'required|integer|min:1',
        ], [
            'items.required' => 'Pilih minimal 1 peralatan untuk digabungkan ke dalam paket.',
            'items.min'      => 'Pilih minimal 1 peralatan untuk digabungkan ke dalam paket.',
        ]);

        DB::transaction(function () use ($request) {
            $itemsClean =$this->gabungkanItemDuplikat($request->items);$deskripsiOtomatis = $this->buatDeskripsiOtomatis($itemsClean);

            $data = [
                'kode_paket'  => $request->kode_paket,
                'nama_paket'  => $request->nama_paket,
                'deskripsi'   => filled($request->deskripsi) ? $request->deskripsi :$deskripsiOtomatis,
                'harga_paket' => $request->harga_paket,
                'status'      => $request->status,
            ];

            if ($request->hasFile('foto')) {
                $data['foto'] =$request->file('foto')->store('paket', 'public');
            }

            $paket = Mpaket::create($data);

            foreach ($itemsClean as $peralatanId =>$jumlah) {
                DB::table('paket_item')->insert([
                    'paket_id'     => $paket->id,
                    'peralatan_id' => $peralatanId,
                    'jumlah'       => $jumlah,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        });

        return redirect()->route('paket.index')->with('success', 'Paket sewa berhasil ditambahkan!');
    }

    public function update(Request $request,$id)
    {
        $paket = Mpaket::findOrFail($id);

        $request->validate([
            'kode_paket'           => 'required|string|max:50|unique:paket,kode_paket,' . $paket->id,
            'nama_paket'           => 'required|string|max:150',
            'harga_paket'          => 'required|numeric|min:0',
            'foto'                 => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'               => 'required|in:aktif,nonaktif',
            'deskripsi'            => 'nullable|string',
            'items'                => 'required|array|min:1',
            'items.*.peralatan_id' => 'required|exists:peralatan,id',
            'items.*.jumlah'       => 'required|integer|min:1',
        ], [
            'items.required' => 'Pilih minimal 1 peralatan untuk digabungkan ke dalam paket.',
            'items.min'      => 'Pilih minimal 1 peralatan untuk digabungkan ke dalam paket.',
        ]);

        DB::transaction(function () use ($request,$paket) {
            $itemsClean =$this->gabungkanItemDuplikat($request->items);$deskripsiOtomatis = $this->buatDeskripsiOtomatis($itemsClean);

            $data = [
                'kode_paket'  => $request->kode_paket,
                'nama_paket'  => $request->nama_paket,
                'deskripsi'   => filled($request->deskripsi) ? $request->deskripsi :$deskripsiOtomatis,
                'harga_paket' => $request->harga_paket,
                'status'      => $request->status,
            ];

            if ($request->hasFile('foto')) {
                if ($paket->foto && !str_starts_with($paket->foto, 'hopewell/') && Storage::disk('public')->exists($paket->foto)) {
                    Storage::disk('public')->delete($paket->foto);
                }
                $data['foto'] =$request->file('foto')->store('paket', 'public');
            }

            $paket->update($data);

            DB::table('paket_item')->where('paket_id', $paket->id)->delete();
            foreach ($itemsClean as $peralatanId =>$jumlah) {
                DB::table('paket_item')->insert([
                    'paket_id'     => $paket->id,
                    'peralatan_id' => $peralatanId,
                    'jumlah'       => $jumlah,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        });

        return redirect()->route('paket.index')->with('update', 'Paket sewa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $paket = Mpaket::findOrFail($id);

        if ($paket->foto && !str_starts_with($paket->foto, 'hopewell/') && Storage::disk('public')->exists($paket->foto)) {
            Storage::disk('public')->delete($paket->foto);
        }

        DB::table('paket_item')->where('paket_id', $paket->id)->delete();$paket->delete();

        return redirect()->route('paket.index')->with('delete', 'Paket sewa berhasil dihapus!');
    }

    private function gabungkanItemDuplikat(array $items): array
    {
        $hasil = [];
        foreach ($items as$row) {
            $id = (int) ($row['peralatan_id'] ?? 0);
            $qty = (int) ($row['jumlah'] ?? 0);
            if ($id > 0 && $qty > 0) {$hasil[$id] = ($hasil[$id] ?? 0) +$qty;
            }
        }
        return $hasil;
    }

    private function buatDeskripsiOtomatis(array $itemsClean): string
    {
        if (empty($itemsClean)) {
            return '';
        }

        $namaAlat = Mperalatan::whereIn('id', array_keys($itemsClean))
            ->pluck('nama_peralatan', 'id');

        $daftarTeks = [];
        foreach ($itemsClean as $id =>$qty) {
            if (isset($namaAlat[$id])) {
                $daftarTeks[] =$qty . 'x ' . $namaAlat[$id];
            }
        }

        return implode(', ', $daftarTeks);
    }
}