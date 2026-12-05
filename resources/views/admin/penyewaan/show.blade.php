@extends('layouts.app')

@section('content')

    <!-- CDN Tailwind, Alpine.js, & SweetAlert2 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS Khusus Cetak Invoice -->
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-invoice, #printable-invoice * {
                visibility: visible;
            }
            #printable-invoice {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 0;
                margin: 0;
                box-shadow: none !important;
                border: none !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <div class="max-w-5xl mx-auto py-4">

        <!-- Top Navigation / Back Button -->
        <div class="no-print flex items-center justify-between mb-6">
            <a href="{{ route('penyewaan.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-emerald-600 transition font-medium">
                <i class="bi bi-arrow-left text-lg"></i> Kembali ke List Penyewaan
            </a>

            <!-- Tombol Cetak Invoice -->
            <button onclick="window.print()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 shadow-sm transition inline-flex items-center gap-2">
                <i class="bi bi-printer text-base"></i>
                <span>Cetak Invoice</span>
            </button>
        </div>

        <!-- INVOICE & DETAIL CARD (Print Target) -->
        <div id="printable-invoice" class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

            <!-- Invoice Header -->
            <div class="flex justify-between items-start border-b pb-6 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-emerald-700 tracking-tight flex items-center gap-2">
                        <i class="bi bi-tent-fill"></i> SIPENCAMP
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Sistem Informasi Penyewaan Alat Camping</p>
                    <p class="text-xs text-gray-500">Basecamp Banjarbaru, Kalimantan Selatan</p>
                </div>
                <div class="text-right">
                    <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold">INVOICE PENYEWAAN</span>
                    <h3 class="text-xl font-mono font-bold text-gray-800 mt-1">{{ $penyewaan->kode_penyewaan }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Dibuat: {{ \Carbon\Carbon::parse($penyewaan->created_at)->format('d M Y H:i') }}</p>
                </div>
            </div>

            <!-- Info Penyewa, Jadwal Sewa & Pembayaran -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8 text-sm">
                <!-- Info Penyewa -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <h4 class="font-bold text-gray-700 uppercase text-xs tracking-wider mb-2 border-b pb-1">Informasi Penyewa</h4>
                    <p class="font-semibold text-gray-800 text-base">{{ $penyewaan->user->name ?? $penyewaan->user->nama ?? 'Pengguna' }}</p>
                    <p class="text-gray-600 mt-1 text-xs"><i class="bi bi-envelope mr-1 text-gray-400"></i> {{ $penyewaan->user->email ?? '-' }}</p>
                    <p class="text-gray-600 text-xs mt-0.5"><i class="bi bi-whatsapp mr-1 text-emerald-600"></i> {{ $penyewaan->user->no_hp ?? '-' }}</p>
                    <p class="text-gray-600 text-xs mt-0.5"><i class="bi bi-geo-alt mr-1 text-gray-400"></i> {{ $penyewaan->user->alamat ?? '-' }}</p>
                </div>

                <!-- Info Tanggal & Status -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <h4 class="font-bold text-gray-700 uppercase text-xs tracking-wider mb-2 border-b pb-1">Detail Jadwal Sewa</h4>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-gray-500 block">Tanggal Sewa:</span>
                            <span class="font-semibold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d M Y') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Rencana Kembali:</span>
                            <span class="font-semibold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali_rencana)->format('d M Y') }}</span>
                        </div>
                        <div class="col-span-2 pt-2 border-t mt-1 flex justify-between items-center">
                            <span class="text-gray-500">Status Transaksi:</span>
                            @php
                                $badges = [
                                    'pending'      => ['cls' => 'bg-amber-100 text-amber-800', 'lbl' => 'Disiapkan Petugas'],
                                    'diproses'     => ['cls' => 'bg-amber-100 text-amber-800', 'lbl' => 'Disiapkan Petugas'],
                                    'disetujui'    => ['cls' => 'bg-blue-100 text-blue-800', 'lbl' => 'Disetujui'],
                                    'siap_diambil' => ['cls' => 'bg-teal-100 text-teal-800 border border-teal-300', 'lbl' => 'Siap Diambil'],
                                    'disewa'       => ['cls' => 'bg-emerald-100 text-emerald-800', 'lbl' => 'Sedang Disewa'],
                                    'dikembalikan' => ['cls' => 'bg-gray-100 text-gray-800', 'lbl' => 'Dikembalikan'],
                                    'selesai'      => ['cls' => 'bg-gray-100 text-gray-800', 'lbl' => 'Selesai'],
                                    'terlambat'    => ['cls' => 'bg-rose-100 text-rose-800', 'lbl' => 'Terlambat'],
                                    'dibatalkan'   => ['cls' => 'bg-red-100 text-red-800', 'lbl' => 'Dibatalkan'],
                                ];
                                $st =$badges[$penyewaan->status] ?? ['cls' => 'bg-gray-100 text-gray-700', 'lbl' => ucfirst($penyewaan->status)];
                            @endphp
                            <span class="px-2.5 py-0.5 text-xs font-bold rounded-full {{ $st['cls'] }}">
                                {{ $st['lbl'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Info Pembayaran & Bukti Bayar -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <h4 class="font-bold text-gray-700 uppercase text-xs tracking-wider mb-2 border-b pb-1">Info Pembayaran</h4>
                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kode Bayar:</span>
                            <span class="font-mono font-semibold text-gray-800">{{ $pembayaran->kode_pembayaran ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode:</span>
                            <span class="font-semibold text-gray-800">{{ $pembayaran->metode_pembayaran ?? 'COD' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status Bayar:</span>
                            <span class="font-semibold {{ ($pembayaran->status ?? '') === 'lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ str_replace('_', ' ', ucfirst($pembayaran->status ?? 'menunggu_verifikasi')) }}
                            </span>
                        </div>
                        @if(!empty($pembayaran?->bukti_bayar))
                            <div class="pt-2 border-t no-print">
                                <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-blue-600 hover:underline font-semibold">
                                    <i class="bi bi-image"></i> Lihat Bukti Transfer
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabel Rincian Item yang Disewa -->
            <div class="mb-8 overflow-hidden rounded-lg border border-gray-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                        <tr>
                            <th class="px-4 py-3 text-center w-12">No</th>
                            <th class="px-4 py-3">Nama Barang / Paket</th>
                            <th class="px-4 py-3 text-center">Tipe Item</th>
                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($penyewaan->details as $index =>$detail)
                            @php
                                $namaTampil =$detail->nama_item ?? $detail->peralatan->nama_peralatan ?? $detail->paket->nama_paket ?? 'Item Sewa';
                                $isPaket = $detail->paket_id || str_contains(strtolower($namaTampil), 'paket');
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-center text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-800">{{ $namaTampil }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-600 border">
                                        {{ $isPaket ? 'Paket' : 'Peralatan' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-gray-600">
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center font-medium">{{ $detail->jumlah }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-800">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-400">Tidak ada detail item.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Kalkulasi Biaya & Catatan / Ulasan Pelanggan -->
            <div class="flex flex-col md:flex-row justify-between items-start gap-6 border-t pt-6">
                <!-- Catatan Transaksi & Rating -->
                <div class="w-full md:w-1/2 text-xs text-gray-500">
                    <p class="font-bold text-gray-700 mb-1">Catatan &amp; Rating Layanan Pelanggan:</p>
                    <p class="bg-gray-50 p-3 rounded-lg border border-gray-200 text-gray-600 italic">
                        {{ $penyewaan->catatan ?: 'Tidak ada catatan tambahan.' }}
                    </p>
                </div>

                <!-- Total Summary Table -->
                <div class="w-full md:w-1/2 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal Biaya Sewa:</span>
                        <span class="font-medium">Rp {{ number_format($penyewaan->total_biaya, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-rose-600">
                        <span>Denda Terlambat:</span>
                        <span class="font-medium">+ Rp {{ number_format($penyewaan->denda ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-emerald-800 border-t pt-2 mt-2">
                        <span>Total Pembayaran:</span>
                        <span>Rp {{ number_format(($penyewaan->total_biaya + ($penyewaan->denda ?? 0)), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Footer Signatures (Print Only) -->
            <div class="hidden print:flex justify-between items-center mt-12 pt-8 text-center text-xs text-gray-600">
                <div>
                    <p class="mb-12">Penyewa (Wajib Lampirkan KTP/KTM),</p>
                    <p class="font-bold underline">{{ $penyewaan->user->name ?? $penyewaan->user->nama ?? 'Pengguna' }}</p>
                </div>
                <div>
                    <p class="mb-12">Petugas Admin SipenCamp,</p>
                    <p class="font-bold underline">{{ auth()->user()->name ?? auth()->user()->nama ?? 'Admin' }}</p>
                </div>
            </div>

        </div>

        <!-- BOTTOM ACTION BUTTONS ALUR STATUS (No Print) -->
        <div class="no-print mt-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-sm text-gray-700 font-semibold block">Alur Operasional Transaksi</span>
                <span class="text-xs text-gray-400">Wajib foto penyewa beserta KTP/KTM asli sebelum status diubah ke Sedang Disewa.</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Status: Pending / Diproses -> Tandai Siap Diambil / Tolak -->
                @if(in_array($penyewaan->status, ['pending', 'diproses', 'disetujui']))
                    <form action="{{ route('penyewaan.updateStatus', $penyewaan->id) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="siap_diambil">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-teal-600 rounded-lg hover:bg-teal-700 transition">
                            <i class="bi bi-check2-circle mr-1"></i> Tandai Siap Diambil
                        </button>
                    </form>

                    <form action="{{ route('penyewaan.updateStatus', $penyewaan->id) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="dibatalkan">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition">
                            <i class="bi bi-x-circle mr-1"></i> Batalkan
                        </button>
                    </form>
                @endif

                <!-- Status: Siap Diambil -> Serahkan Barang & Verifikasi KTP (jadi Disewa) -->
                @if($penyewaan->status == 'siap_diambil')
                    <form action="{{ route('penyewaan.updateStatus', $penyewaan->id) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="disewa">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition">
                            <i class="bi bi-person-badge mr-1"></i> Konfirmasi KTP &amp; Serahkan Barang
                        </button>
                    </form>
                @endif

                <!-- Status: Disewa / Terlambat -> Terima Kembali (jadi Dikembalikan) -->
                @if(in_array($penyewaan->status, ['disewa', 'terlambat']))
                    <form action="{{ route('penyewaan.updateStatus', $penyewaan->id) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="dikembalikan">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 transition">
                            <i class="bi bi-box-arrow-in-down-left mr-1"></i> Terima Pengembalian Barang
                        </button>
                    </form>
                @endif
            </div>
        </div>

    </div>

    <!-- SCRIPT SWEETALERT2 TOAST -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif
    </script>

@endsection