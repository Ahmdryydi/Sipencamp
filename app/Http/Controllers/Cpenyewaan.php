<?php

namespace App\Http\Controllers;

use App\Models\Mpembayaran;
use App\Models\Mpenyewaan;
use App\Models\Mperalatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Cpenyewaan extends Controller
{
    /**
     * Menampilkan daftar transaksi penyewaan.
     */
    public function index()
    {
        $penyewaans = Mpenyewaan::with(['user', 'details.peralatan', 'details.paket'])
            ->latest()
            ->get();

        $pembayarans = Mpembayaran::whereIn('penyewaan_id', $penyewaans->pluck('id'))
            ->get()
            ->keyBy('penyewaan_id');

        return view('admin.penyewaan.index', compact('penyewaans', 'pembayarans'));
    }

    /**
     * Menampilkan detail transaksi penyewaan (Invoice).
     */
    public function show($id)
    {
        $penyewaan = Mpenyewaan::with(['user', 'details.peralatan', 'details.paket'])
            ->findOrFail($id);

        $pembayaran = Mpembayaran::where('penyewaan_id', $penyewaan->id)->first();

        return view('admin.penyewaan.show', compact('penyewaan', 'pembayaran'));
    }

    /**
     * Update status operasional transaksi & sinkronisasi stok peralatan + komposisi paket.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,disetujui,siap_diambil,disewa,dikembalikan,selesai,terlambat,dibatalkan',
        ]);

        $penyewaan = Mpenyewaan::with('details')->findOrFail($id);
        $statusLama = $penyewaan->status;
        $statusBaru = $request->status;

        if ($statusLama === $statusBaru) {
            return redirect()->back()->with('info', 'Status pesanan tidak berubah.');
        }

        $statusSedangKeluar = ['disewa', 'terlambat'];
        $statusSelesaiAtauBatal = ['dikembalikan', 'selesai', 'dibatalkan'];

        try {
            DB::transaction(function () use ($penyewaan, $statusLama, $statusBaru, $statusSedangKeluar, $statusSelesaiAtauBatal) {
                // 1. Barang baru diserahkan ke penyewa -> kurangi stok_tersedia (satuan & isi paket)
                if (!in_array($statusLama, $statusSedangKeluar) && in_array($statusBaru, $statusSedangKeluar)) {
                    $kebutuhanAlat = $this->hitungKebutuhanPeralatan($penyewaan);

                    foreach ($kebutuhanAlat as $peralatanId => $qtyKeluar) {
                        $alat = Mperalatan::lockForUpdate()->find($peralatanId);
                        if (!$alat) {
                            continue;
                        }

                        if ($alat->stok_tersedia < $qtyKeluar) {
                            throw new \RuntimeException(
                                "Stok {$alat->nama_peralatan} tidak mencukupi (tersedia {$alat->stok_tersedia}, dibutuhkan {$qtyKeluar})."
                            );
                        }

                        $alat->stok_tersedia -= $qtyKeluar;
                        $alat->save();
                    }

                    // Otomatis tandai pembayaran lunas saat barang diserahkan
                    Mpembayaran::where('penyewaan_id', $penyewaan->id)->update([
                        'status' => 'lunas',
                    ]);
                }

                // 2. Barang sebelumnya sedang disewa -> dikembalikan / selesai / dibatalkan -> pulihkan stok_tersedia
                if (in_array($statusLama, $statusSedangKeluar) && in_array($statusBaru, $statusSelesaiAtauBatal)) {
                    $kebutuhanAlat = $this->hitungKebutuhanPeralatan($penyewaan);

                    foreach ($kebutuhanAlat as $peralatanId => $qtyKembali) {
                        $alat = Mperalatan::lockForUpdate()->find($peralatanId);
                        if (!$alat) {
                            continue;
                        }

                        $alat->stok_tersedia = min($alat->stok, $alat->stok_tersedia + $qtyKembali);
                        $alat->save();
                    }
                }

                // Catat tanggal pengembalian aktual
                if (in_array($statusBaru, ['dikembalikan', 'selesai'])) {
                    $penyewaan->tanggal_kembali_aktual = Carbon::now()->toDateString();
                }

                $penyewaan->status = $statusBaru;
                $penyewaan->save();
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $labelStatus = str_replace('_', ' ', ucfirst($statusBaru));

        return redirect()->back()->with('success', "Status pesanan {$penyewaan->kode_penyewaan} diperbarui menjadi {$labelStatus} dan stok otomatis disinkronkan.");
    }

    /**
     * Menghitung total qty tiap peralatan_id dari detail penyewaan (menggabungkan item satuan & komponen paket_item).
     */
    private function hitungKebutuhanPeralatan(Mpenyewaan $penyewaan): array
    {
        $totalPerAlat = [];

        foreach ($penyewaan->details as $detail) {
            if ($detail->peralatan_id) {
                $totalPerAlat[$detail->peralatan_id] = ($totalPerAlat[$detail->peralatan_id] ?? 0) + (int) $detail->jumlah;
            } elseif ($detail->paket_id) {
                $komponenPaket = DB::table('paket_item')
                    ->where('paket_id', $detail->paket_id)
                    ->get();

                foreach ($komponenPaket as $item) {
                    $qtyTotal = (int) $item->jumlah * (int) $detail->jumlah;
                    $totalPerAlat[$item->peralatan_id] = ($totalPerAlat[$item->peralatan_id] ?? 0) + $qtyTotal;
                }
            }
        }

        return $totalPerAlat;
    }
}