<?php

namespace App\Http\Controllers;

use App\Models\Mpenyewaan;
use App\Models\MpenyewaanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Claporan extends Controller
{
    public function index(Request $request)
    {
        $tgl_mulai     =$request->input('tgl_mulai', date('Y-m-01'));
        $tgl_selesai   =$request->input('tgl_selesai', date('Y-m-t'));
        $jenis_laporan =$request->input('jenis_laporan', 'pendapatan');

        $laporans = $this->getLaporanData($tgl_mulai, $tgl_selesai,$jenis_laporan);

        return view('admin.laporan.index', compact('laporans', 'tgl_mulai', 'tgl_selesai', 'jenis_laporan'));
    }

    public function exportExcel(Request $request)
    {
        $tgl_mulai     =$request->input('tgl_mulai', date('Y-m-01'));
        $tgl_selesai   =$request->input('tgl_selesai', date('Y-m-t'));
        $jenis_laporan =$request->input('jenis_laporan', 'pendapatan');

        $laporans = $this->getLaporanData($tgl_mulai, $tgl_selesai,$jenis_laporan);

        // Jika Maatwebsite Excel tersedia dan LaporanExport ada, gunakan package tersebut
        if (class_exists(\Maatwebsite\Excel\Facades\Excel::class) && class_exists(\App\Exports\LaporanExport::class)) {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\LaporanExport($laporans,$jenis_laporan),
                'Laporan_' . $jenis_laporan . '_' . date('Ymd') . '.xlsx'
            );
        }

        // Fallback CSV (Langsung terbuka rapi di Microsoft Excel)
        $filename = 'Laporan_' .$jenis_laporan . '_' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($laporans, $jenis_laporan) {$file = fopen('php://output', 'w');
            // BOM UTF-8 agar karakter terbaca rapi di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($jenis_laporan === 'peralatan_terlaris') {
                fputcsv($file, ['Rank', 'Nama Peralatan / Paket', 'Total Unit Disewa', 'Frekuensi Transaksi']);
                foreach ($laporans as $i =>$row) {
                    fputcsv($file, [$i + 1,
                        $row->nama_item ?? $row->peralatan->nama_peralatan ?? 'Item',
                        $row->total_disewa,$row->total_transaksi,
                    ]);
                }
            } else {
                fputcsv($file, ['No', 'Kode Penyewaan', 'Pelanggan', 'Tanggal Pesan', 'Status', 'Total Biaya (Rp)']);
                foreach ($laporans as $i =>$row) {
                    fputcsv($file, [$i + 1,
                        $row->kode_penyewaan ?? ('TRX-' . str_pad($row->id, 5, '0', STR_PAD_LEFT)),
                        $row->user->name ?? $row->user->nama ?? 'Customer',
                        \Carbon\Carbon::parse($row->created_at)->format('d-m-Y H:i'),
                        strtoupper($row->status),
                        ($row->total_biaya ?? $row->total_harga ?? 0) + ($row->denda ?? 0),
                    ]);
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200,$headers);
    }

    public function exportPdf(Request $request)
    {
        $tgl_mulai     =$request->input('tgl_mulai', date('Y-m-01'));
        $tgl_selesai   =$request->input('tgl_selesai', date('Y-m-t'));
        $jenis_laporan =$request->input('jenis_laporan', 'pendapatan');

        $laporans = $this->getLaporanData($tgl_mulai, $tgl_selesai,$jenis_laporan);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) && view()->exists('admin.laporan.pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan.pdf', compact('laporans', 'tgl_mulai', 'tgl_selesai', 'jenis_laporan'));
            return $pdf->stream('Laporan_' .$jenis_laporan . '_' . date('Ymd') . '.pdf');
        }

        // Fallback mode cetak langsung dari halaman laporan
        return redirect()->route('laporan.index', [
            'tgl_mulai'     => $tgl_mulai,
            'tgl_selesai'   => $tgl_selesai,
            'jenis_laporan' => $jenis_laporan,
            'print'         => 1,
        ]);
    }

    private function getLaporanData($tgl_mulai, $tgl_selesai,$jenis_laporan)
    {
        if ($jenis_laporan === 'pendapatan') {
            return Mpenyewaan::with('user')
                ->whereNotIn('status', ['dibatalkan'])
                ->whereBetween(DB::raw('DATE(created_at)'), [$tgl_mulai,$tgl_selesai])
                ->latest()
                ->get();
        } elseif ($jenis_laporan === 'penyewaan') {
            return Mpenyewaan::with(['user', 'details'])
                ->whereBetween(DB::raw('DATE(created_at)'), [$tgl_mulai,$tgl_selesai])
                ->latest()
                ->get();
        } else { // peralatan_terlaris (mencakup peralatan satuan maupun paket sewa)
            return MpenyewaanDetail::select(
                    'nama_item',
                    'peralatan_id',
                    DB::raw('SUM(jumlah) as total_disewa'),
                    DB::raw('COUNT(DISTINCT penyewaan_id) as total_transaksi')
                )
                ->whereHas('penyewaan', function ($query) use ($tgl_mulai, $tgl_selesai) {$query->whereNotIn('status', ['dibatalkan'])
                            ->whereBetween(DB::raw('DATE(created_at)'), [$tgl_mulai,$tgl_selesai]);
                })
                ->groupBy('nama_item', 'peralatan_id')
                ->orderByDesc('total_disewa')
                ->with('peralatan')
                ->get();
        }
    }
}