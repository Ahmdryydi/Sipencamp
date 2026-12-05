<?php

namespace App\Http\Controllers;

use App\Models\Mpembayaran;
use Illuminate\Http\Request;

class Cpembayaran extends Controller
{
    /**
     * Menampilkan daftar riwayat dan status pembayaran.
     */
    public function index()
    {
        $pembayarans = Mpembayaran::with(['penyewaan.user'])
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    /**
     * Verifikasi (Lunas) atau tolak pembayaran pelanggan beserta catatan admin.
     */
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:lunas,terverifikasi,ditolak',
            'catatan_admin'   => 'nullable|string|max:300',
        ]);

        $pembayaran = Mpembayaran::with('penyewaan')->findOrFail($id);
        $pembayaran->status = $request->status;

        if (!$pembayaran->tanggal_bayar) {
            $pembayaran->tanggal_bayar = now();
        }
        $pembayaran->save();

        if ($pembayaran->penyewaan) {
            // Jika verifikasi berhasil -> ubah pesanan 'pending'/'diproses' jadi 'siap_diambil'
            if (in_array($request->status, ['lunas', 'terverifikasi'])) {
                if (in_array($pembayaran->penyewaan->status, ['pending', 'diproses'])) {
                    $pembayaran->penyewaan->update(['status' => 'siap_diambil']);
                }
            }

            // Jika pembayaran ditolak -> batalkan pesanan & simpan alasan ke catatan pesanan
            if ($request->status === 'ditolak') {
                $alasan = $request->filled('catatan_admin')
                    ? "[Pembayaran Ditolak: {$request->catatan_admin}]"
                    : "[Pembayaran Ditolak oleh Admin]";

                $catatanBaru = trim(($pembayaran->penyewaan->catatan ? $pembayaran->penyewaan->catatan . ' | ' : '') . $alasan);

                $pembayaran->penyewaan->update([
                    'status'  => 'dibatalkan',
                    'catatan' => $catatanBaru,
                ]);
            }
        }

        $label = in_array($request->status, ['lunas', 'terverifikasi']) ? 'Lunas / Terverifikasi' : 'Ditolak';

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui menjadi ' . $label . '.');
    }
}