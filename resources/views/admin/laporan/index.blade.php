@extends('layouts.app')

@section('content')

    <!-- CDN Tailwind & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @media print {
            .sidebar-wrapper, .navbar-custom, .no-print {
                display: none !important;
            }
            .main-content, .content-wrapper {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
        }
    </style>

    <div class="p-6">
        <!-- Page Header -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4 no-print">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan Transaksi &amp; Operasional</h1>
                <p class="text-gray-500 text-sm">Filter data laporan berdasarkan periode dan jenis aktivitas sistem SipenCamp.</p>
            </div>

            <!-- Export Buttons -->
            <div class="flex items-center gap-2">
                <a href="{{ route('laporan.excel', request()->only(['tgl_mulai', 'tgl_selesai', 'jenis_laporan'])) }}"
                   class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition flex items-center gap-2 shadow-sm">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel / CSV
                </a>
                <button type="button" onclick="window.print()"
                   class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm font-medium hover:bg-gray-900 transition flex items-center gap-2 shadow-sm">
                    <i class="bi bi-printer"></i> Cetak / PDF
                </button>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm mb-6 no-print">
            <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" value="{{ $tgl_mulai }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" value="{{ $tgl_selesai }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Laporan</label>
                    <select name="jenis_laporan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                        <option value="pendapatan" {{ $jenis_laporan === 'pendapatan' ? 'selected' : '' }}>Laporan Pendapatan (Aktif &amp; Selesai)</option>
                        <option value="penyewaan" {{ $jenis_laporan === 'penyewaan' ? 'selected' : '' }}>Semua Riwayat Penyewaan</option>
                        <option value="peralatan_terlaris" {{ $jenis_laporan === 'peralatan_terlaris' ? 'selected' : '' }}>Peralatan &amp; Paket Terlaris</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full py-2 bg-emerald-700 text-white rounded-lg text-sm font-medium hover:bg-emerald-800 transition flex items-center justify-center gap-2">
                        <i class="bi bi-filter"></i> Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>

        <!-- Data Table Output -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4 border-b bg-gray-50 flex flex-wrap justify-between items-center gap-2">
                <div>
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wider block">
                        {{ str_replace('_', ' ', strtoupper($jenis_laporan)) }} — SIPENCAMP BANJARBARU
                    </span>
                    <span class="text-xs text-gray-500">
                        Periode: {{ date('d M Y', strtotime($tgl_mulai)) }} s/d {{ date('d M Y', strtotime($tgl_selesai)) }}
                    </span>
                </div>
                <span class="text-xs text-gray-500">Total Data: <strong>{{ $laporans->count() }}</strong></span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-xs text-gray-600 uppercase tracking-wider border-b">
                        @if ($jenis_laporan === 'pendapatan' || $jenis_laporan === 'penyewaan')
                            <tr>
                                <th class="px-4 py-3 text-center w-12">No</th>
                                <th class="px-4 py-3">Kode Penyewaan</th>
                                <th class="px-4 py-3">Pelanggan</th>
                                <th class="px-4 py-3 text-center">Tanggal Pesan</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Total Biaya</th>
                            </tr>
                        @else
                            <tr>
                                <th class="px-4 py-3 text-center w-16">Rank</th>
                                <th class="px-4 py-3">Nama Peralatan / Paket</th>
                                <th class="px-4 py-3 text-center">Total Unit Disewa</th>
                                <th class="px-4 py-3 text-center">Frekuensi Transaksi</th>
                            </tr>
                        @endif
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php $grandTotal = 0; @endphp
                        @forelse ($laporans as $index => $row)
                            @if ($jenis_laporan === 'pendapatan' || $jenis_laporan === 'penyewaan')
                                @php
                                    $nominal = $row->total_biaya ?? $row->total_harga ?? 0;
                                    if ($row->status !== 'dibatalkan') {
                                        $grandTotal += $nominal;
                                    }
                                    $statusBadges = [
                                        'pending'      => ['cls' => 'bg-amber-100 text-amber-800', 'lbl' => 'Disiapkan'],
                                        'diproses'     => ['cls' => 'bg-amber-100 text-amber-800', 'lbl' => 'Disiapkan'],
                                        'siap_diambil' => ['cls' => 'bg-teal-100 text-teal-800', 'lbl' => 'Siap Diambil'],
                                        'disewa'       => ['cls' => 'bg-emerald-100 text-emerald-800', 'lbl' => 'Sedang Disewa'],
                                        'dikembalikan' => ['cls' => 'bg-gray-100 text-gray-800', 'lbl' => 'Dikembalikan'],
                                        'selesai'      => ['cls' => 'bg-gray-100 text-gray-800', 'lbl' => 'Selesai'],
                                        'terlambat'    => ['cls' => 'bg-rose-100 text-rose-800', 'lbl' => 'Terlambat'],
                                        'dibatalkan'   => ['cls' => 'bg-red-100 text-red-800', 'lbl' => 'Dibatalkan'],
                                    ];
                                    $st = $statusBadges[$row->status] ?? ['cls' => 'bg-gray-100 text-gray-700', 'lbl' => ucfirst($row->status)];
                                @endphp
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3 text-center text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-mono font-semibold text-emerald-700">
                                        <a href="{{ route('penyewaan.show', $row->id) }}" class="hover:underline">
                                            {{ $row->kode_penyewaan ?? ('TRX-' . str_pad($row->id, 5, '0', STR_PAD_LEFT)) }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $row->user->name ?? $row->user->nama ?? 'Customer' }}</td>
                                    <td class="px-4 py-3 text-center text-xs text-gray-500">{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y, H:i') }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $st['cls'] }}">
                                            {{ $st['lbl'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-800">
                                        Rp {{ number_format($nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @else
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3 text-center font-bold text-gray-600">#{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-800">
                                        {{ $row->nama_item ?? $row->peralatan->nama_peralatan ?? ('Peralatan #' . $row->peralatan_id) }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-emerald-600">{{ $row->total_disewa }} unit</td>
                                    <td class="px-4 py-3 text-center text-gray-600">{{ $row->total_transaksi }} transaksi</td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">Tidak ada data laporan untuk periode dan kriteria ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (($jenis_laporan === 'pendapatan' || $jenis_laporan === 'penyewaan') && $laporans->count() > 0)
                        <tfoot class="bg-emerald-50/60 border-t-2 border-emerald-200">
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-right font-bold text-gray-700 uppercase text-xs">
                                    Total Pendapatan (Tidak Termasuk Dibatalkan)
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-emerald-700 text-base">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    @if(request('print') == 1)
        <script>
            window.addEventListener('DOMContentLoaded', () => window.print());
        </script>
    @endif

@endsection