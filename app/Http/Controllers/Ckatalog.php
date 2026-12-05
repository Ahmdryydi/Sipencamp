<?php

namespace App\Http\Controllers;

use App\Models\Mperalatan;
use App\Models\Mpaket;
use App\Models\Mkategori;
use App\Models\MrekomendasiPaket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Ckatalog extends Controller
{
    /**
     * Halaman Beranda Pelanggan (/)
     */
    public function index(Request $request)
    {
        $kategoriList = Mkategori::all();

        // Ambil 8 peralatan aktif untuk bagian "Pilihan Terbaik Minggu Ini!"
        $pilihanTerbaik = Mperalatan::with('kategori')
            ->where('status', 'aktif')
            ->orderBy('id', 'asc')
            ->take(8)
            ->get();

        // Ambil paket hemat aktif
        $pakets = Mpaket::where('status', 'aktif')
            ->orderBy('id', 'asc')
            ->get();

        $rekomendasiAI = null;
        if (Auth::check()) {
            $rekomendasiAI = MrekomendasiPaket::with('paket')
                ->where('user_id', Auth::id())
                ->orderByDesc('skor')
                ->take(3)
                ->get();
        }

        return view('user.katalog.index', compact('pilihanTerbaik', 'pakets', 'kategoriList', 'rekomendasiAI'));
    }

    public function products(Request $request)
    {
        if ($request->has('tgl_ambil')) {
            session([
                'tgl_ambil' => $request->tgl_ambil,
                'durasi' => $request->durasi ?? 2,
                'tgl_kembali' => $request->tgl_kembali,
            ]);
        }

        $kategoriList = Mkategori::orderBy('id', 'asc')->get();

        $peralatanList = Mperalatan::with('kategori')
            ->where('status', 'aktif')
            ->orderBy('kategori_id', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $paketList = Mpaket::where('status', 'aktif')
            ->orderBy('id', 'asc')
            ->get();

        $search = $request->input('search', '');
        $kategori = $request->input('kategori', '');

        return view('user.katalog.products', compact('kategoriList', 'peralatanList', 'paketList', 'search', 'kategori'));
    }

    public function detailAlat($id)
    {
        $item = Mperalatan::with('kategori')->findOrFail($id);
        return view('user.katalog.detail_alat', compact('item'));
    }

    public function detailPaket($id)
    {
        $paket = Mpaket::with('items.peralatan')->findOrFail($id);
        return view('user.katalog.detail_paket', compact('paket'));
    }
}