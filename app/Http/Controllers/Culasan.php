<?php

namespace App\Http\Controllers;

use App\Models\Mulasan;
use Illuminate\Support\Facades\DB;

class Culasan extends Controller
{
    /**
     * Menampilkan daftar ulasan & rating dari customer.
     */
    public function index()
    {
        $ulasans = Mulasan::with(['user', 'peralatan', 'paket'])
            ->latest()
            ->get();

        // Ambil peta kode penyewaan untuk ulasan yang tertaut ke transaksi
        $penyewaanIds = $ulasans->pluck('penyewaan_id')->filter()->unique();
        $kodePenyewaans = $penyewaanIds->isNotEmpty()
            ? DB::table('penyewaan')->whereIn('id', $penyewaanIds)->pluck('kode_penyewaan', 'id')
            : collect();

        return view('admin.ulasan.index', compact('ulasans', 'kodePenyewaans'));
    }

    /**
     * Hapus ulasan (Moderasi jika terindikasi spam/tidak layak).
     */
    public function destroy($id)
    {
        $ulasan = Mulasan::findOrFail($id);
        $ulasan->delete();

        return redirect()->back()->with('success', 'Ulasan berhasil dihapus dari sistem.');
    }
}