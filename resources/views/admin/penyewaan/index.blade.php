@extends('layouts.app')

@section('content')

    <!-- CDN Tailwind, Alpine.js, & SweetAlert2 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Main Wrapper Alpine.js -->
    <div x-data="{ 
        openUpdateStatus: false,
        statusId: null,
        statusKode: '',
        statusSelected: '',
        openBuktiModal: false,
        buktiUrl: '',
        buktiKode: '',
        searchQuery: '',
        filterStatus: ''
    }">

        <!-- Page Header -->
        <div class="page-header flex flex-wrap justify-between items-center gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Transaksi Penyewaan</h1>
                <p class="text-gray-500 text-sm">Kelola penyiapan peralatan, verifikasi identitas (KTP/KTM), pembayaran, dan pengembalian.</p>
            </div>
        </div>

        <!-- Table Container Card -->
        <div class="table-card-custom bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Header Controls -->
            <div class="table-header-control flex flex-wrap justify-between items-center gap-3 p-4 border-b">
                <!-- Search bar -->
                <div class="relative w-full sm:w-72">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" x-model="searchQuery"
                        class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                        placeholder="Cari Kode, Nama, atau Alat...">
                </div>

                <!-- Filter Status -->
                <div class="flex items-center gap-2">
                    <select x-model="filterStatus" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Status</option>
                        <option value="pending">Pending / Disiapkan</option>
                        <option value="siap_diambil">Siap Diambil</option>
                        <option value="disewa">Sedang Disewa</option>
                        <option value="dikembalikan">Dikembalikan</option>
                        <option value="terlambat">Terlambat</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
            </div>

            <!-- Responsive Table Wrapper -->
            <div class="table-responsive overflow-x-auto">
                <table class="table-custom w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3">Kode &amp; Penyewa</th>
                            <th class="px-4 py-3">Peralatan Disewa</th>
                            <th class="px-4 py-3">Jadwal Sewa</th>
                            <th class="px-4 py-3">Total &amp; Pembayaran</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($penyewaans as $index =>$item)
                            @php
                                $bayar = $pembayarans[$item->id] ?? null;
                                $namaPenyewa = $item->user->name ?? $item->user->nama ?? 'Pengguna';
                                $noHpPenyewa =$item->user->no_hp ?? '-';
                                $daftarAlat = $item->details->map(function($d) {
                                    $nama =$d->nama_item ?? $d->peralatan->nama_peralatan ?? $d->paket->nama_paket ?? 'Peralatan';
                                    return $nama . ' (' .$d->jumlah . 'x)';
                                })->implode(', ');
                                $searchKey = strtolower($item->kode_penyewaan . ' ' . $namaPenyewa . ' ' .$daftarAlat);
                            @endphp

                            <tr class="hover:bg-gray-50/60 transition"
                                x-show="(searchQuery === '' || '{{ addslashes($searchKey) }}'.includes(searchQuery.toLowerCase())) && (filterStatus === '' \vert{}\vert{} filterStatus === '{{$item->status }}')">
                                
                                <!-- Nomor Urut -->
                                <td class="text-center px-4 py-3 text-gray-500">{{ $index + 1 }}</td>

                                <!-- Kode & Nama Penyewa -->
                                <td class="px-4 py-3">
                                    <a href="{{ route('penyewaan.show', $item->id) }}" class="font-mono font-bold text-emerald-700 hover:underline block">
                                        {{ $item->kode_penyewaan }}
                                    </a>
                                    <div class="font-medium text-gray-800">{{ $namaPenyewa }}</div>
                                    <div class="text-xs text-gray-400"><i class="bi bi-whatsapp text-emerald-600"></i> {{ $noHpPenyewa }}</div>
                                </td>

                                <!-- Peralatan Disewa -->
                                <td class="px-4 py-3 text-gray-700 max-w-xs">
                                    <div class="line-clamp-2 text-xs leading-relaxed">
                                        {{ $daftarAlat ?: 'Peralatan Camping' }}
                                    </div>
                                </td>

                                <!-- Jadwal Sewa -->
                                <td class="px-4 py-3 text-xs text-gray-600 whitespace-nowrap">
                                    <div>Ambil: <strong class="text-gray-800">{{ \Carbon\Carbon::parse($item->tanggal_sewa)->format('d M Y') }}</strong></div>
                                    <div>Kembali: <strong class="text-gray-800">{{ \Carbon\Carbon::parse($item->tanggal_kembali_rencana)->format('d M Y') }}</strong></div>
                                </td>

                                <!-- Total Biaya & Info Pembayaran -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-bold text-gray-800">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</div>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-xs text-gray-500">{{ $bayar->metode_pembayaran ?? 'COD' }}</span>
                                        @if(!empty($bayar?->bukti_bayar))
                                            <button type="button"
                                                @click="openBuktiModal = true; buktiUrl = '{{ asset('storage/' . $bayar->bukti_bayar) }}'; buktiKode = '{{$item->kode_penyewaan }}';"
                                                class="text-[11px] px-1.5 py-0.5 bg-blue-50 text-blue-600 border border-blue-200 rounded hover:bg-blue-100 font-medium">
                                                <i class="bi bi-image"></i> Bukti
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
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
                                        $st =$badges[$item->status] ?? ['cls' => 'bg-gray-100 text-gray-700', 'lbl' => ucfirst($item->status)];
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $st['cls'] }}">
                                        {{ $st['lbl'] }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-1.5">
                                        <!-- Tombol Cepat: Tandai Siap Diambil -->
                                        @if(in_array($item->status, ['pending', 'diproses']))
                                            <form action="{{ route('penyewaan.status', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="siap_diambil">
                                                <button type="submit"
                                                    class="px-2.5 py-1.5 text-xs font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-lg transition shadow-sm"
                                                    title="Ubah status menjadi Siap Diambil">
                                                    <i class="bi bi-check2-circle"></i> Siap Diambil
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Detail Link -->
                                        <a href="{{ route('penyewaan.show', $item->id) }}"
                                            class="p-1.5 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition"
                                            title="Lihat Detail">
                                            <i class="bi bi-eye text-base"></i>
                                        </a>

                                        <!-- Ubah Status Quick Action Modal -->
                                        <button type="button"
                                            class="p-1.5 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition"
                                            title="Ubah Status Lainnya" @click="
                                                openUpdateStatus = true;
                                                statusId = '{{ $item->id }}';
                                                statusKode = '{{ $item->kode_penyewaan }}';
                                                statusSelected = '{{ $item->status }}';
                                            ">
                                            <i class="bi bi-gear text-base"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada transaksi penyewaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Info -->
            <div class="table-footer-control flex justify-between items-center p-4 border-t bg-gray-50/40">
                <span class="text-gray-500 text-xs">Total {{ $penyewaans->count() }} transaksi tercatat</span>
            </div>
        </div>

        <!-- MODAL QUICK UBAH STATUS -->
        <div x-show="openUpdateStatus" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openUpdateStatus = false" class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 transform transition-all">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Ubah Status Transaksi</h3>
                <p class="text-xs text-gray-500 mb-4">Kode Transaksi: <span class="font-mono font-semibold text-emerald-600" x-text="statusKode"></span></p>

                <form :action="'/penyewaan/' + statusId + '/status'" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 text-sm mb-2">Pilih Status Baru</label>
                        <select name="status" x-model="statusSelected" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none text-sm">
                            <option value="pending">Pending (Disiapkan Petugas)</option>
                            <option value="siap_diambil">Siap Diambil (Notifikasi ke Pelanggan)</option>
                            <option value="disewa">Disewa (KTP Difoto &amp; Barang Diserahkan)</option>
                            <option value="dikembalikan">Dikembalikan</option>
                            <option value="terlambat">Terlambat</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <button type="button" @click="openUpdateStatus = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL PRATINJAU BUKTI PEMBAYARAN -->
        <div x-show="openBuktiModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openBuktiModal = false" class="bg-white rounded-xl shadow-xl w-full max-w-md p-5">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="font-bold text-gray-800 text-sm">Bukti Pembayaran (<span x-text="buktiKode" class="font-mono text-emerald-700"></span>)</h4>
                    <button type="button" @click="openBuktiModal = false" class="text-gray-400 hover:text-gray-700"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="rounded-lg overflow-hidden border bg-gray-50 flex justify-center">
                    <img :src="buktiUrl" alt="Bukti Pembayaran" class="max-h-96 object-contain">
                </div>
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