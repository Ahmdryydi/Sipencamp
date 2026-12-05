<?php

namespace App\Http\Controllers;

use App\Models\Mperalatan;
use App\Models\Mpenyewaan;
use App\Models\Mulasan;
use Illuminate\Support\Facades\DB;

class Cdashboard extends Controller
{
    public function index()
    {
        // 1. KARTU RINGKASAN STATISTIK
        $totalPeralatan = Mperalatan::count();

        // Penyewaan Aktif (semua status berjalan selain dikembalikan, selesai, dibatalkan)
        $penyewaanAktif = Mpenyewaan::whereIn('status', [
            'pending',
            'diproses',
            'disetujui',
            'siap_diambil',
            'disewa',
            'terlambat',
        ])->count();

        // Pendapatan Bulan Ini (termasuk denda jika ada)
        $pendapatanBulanIni = Mpenyewaan::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->whereNotIn('status', ['dibatalkan'])
            ->sum(DB::raw('total_biaya + COALESCE(denda, 0)'));

        // Peringatan Stok Menipis (stok_tersedia <= 2)
        $stokMenipis = Mperalatan::where('status', 'aktif')
            ->where('stok_tersedia', '<=', 2)
            ->orderBy('stok_tersedia', 'asc')
            ->get(['id', 'kode_peralatan', 'nama_peralatan', 'stok_tersedia', 'stok']);

        // Rating Rata-rata dari tabel ulasan
        $ratingRataRata = round(Mulasan::avg('rating') ?? 0, 1);

        // 2. TABEL PENYEWAAN TERBARU (5 Transaksi Terakhir)
        $penyewaanTerbaru = Mpenyewaan::with('user')
            ->latest()
            ->take(5)
            ->get();

        // 3. DATA GRAFIK PENDAPATAN PER BULAN (12 Bulan Tahun Ini)
        $grafikPendapatan = [];
        for ($m = 1; $m <= 12; $m++) {
            $total = Mpenyewaan::whereMonth('created_at', $m)
                ->whereYear('created_at', now()->year)
                ->whereNotIn('status', ['dibatalkan'])
                ->sum(DB::raw('total_biaya + COALESCE(denda, 0)'));
            $grafikPendapatan[] = (int) $total;
        }

        // 4. DATA GRAFIK DONUT (Kategori Peralatan Paling Sering Disewa)
        $kategoriDisewa = DB::table('penyewaan_detail')
            ->join('peralatan', 'penyewaan_detail.peralatan_id', '=', 'peralatan.id')
            ->join('kategori', 'peralatan.kategori_id', '=', 'kategori.id')
            ->select('kategori.nama_kategori', DB::raw('SUM(penyewaan_detail.jumlah) as total_disewa'))
            ->groupBy('kategori.id', 'kategori.nama_kategori')
            ->orderByDesc('total_disewa')
            ->take(5)
            ->get();

        // Cadangan jika pesanan berupa Paket (peralatan_id null), tampilkan item terlaris dari nama_item
        if ($kategoriDisewa->isEmpty()) {
            $itemTerlaris = DB::table('penyewaan_detail')
                ->select(
                    DB::raw("COALESCE(nama_item, 'Paket Sewa') as label"),
                    DB::raw('SUM(jumlah) as total_disewa')
                )
                ->groupBy('label')
                ->orderByDesc('total_disewa')
                ->take(5)
                ->get();

            $kategoriLabels = $itemTerlaris->pluck('label');
            $kategoriData = $itemTerlaris->pluck('total_disewa');
        } else {
            $kategoriLabels = $kategoriDisewa->pluck('nama_kategori');
            $kategoriData = $kategoriDisewa->pluck('total_disewa');
        }

        return view('admin.dashboard', compact(
            'totalPeralatan',
            'penyewaanAktif',
            'pendapatanBulanIni',
            'ratingRataRata',
            'penyewaanTerbaru',
            'grafikPendapatan',
            'kategoriLabels',
            'kategoriData'
        ));
    }
}