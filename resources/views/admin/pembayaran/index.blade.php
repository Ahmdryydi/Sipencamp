@extends('layouts.app')

@section('content')

    <!-- CDN Tailwind, Alpine.js, & SweetAlert2 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <div x-data="{ 
        openModalBukti: false,
        imgBukti: '',
        kodeBayar: '',
        openVerifikasi: false,
        bayarId: null,
        kodeBayarVerif: '',
        statusVerifikasi: '',
        catatanAdmin: '',
        searchQuery: '',
        filterStatus: ''
    }">

        <!-- Page Header -->
        <div class="page-header flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Verifikasi Pembayaran</h1>
                <p class="text-gray-500 text-sm">Kelola dan verifikasi pembayaran COD, QRIS, E-Wallet, maupun Transfer Bank.</p>
            </div>
        </div>

        <!-- Table Card Wrapper -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header Controls -->
            <div class="p-4 border-b flex flex-wrap justify-between items-center gap-4">
                <div class="relative w-full sm:w-72">
                    <i class="bi bi-search absolute left-3 top-2.5 text-gray-400"></i>
                    <input type="text" x-model="searchQuery"
                        class="pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm w-full focus:ring-2 focus:ring-emerald-500 outline-none"
                        placeholder="Cari Kode Bayar, Sewa, atau Nama...">
                </div>
                <div class="flex items-center gap-2">
                    <select x-model="filterStatus" class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu Verifikasi</option>
                        <option value="lunas">Lunas / Terverifikasi</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
            </div>

            <!-- Table Responsive -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider border-b">
                        <tr>
                            <th class="px-4 py-3 text-center w-10">No</th>
                            <th class="px-4 py-3">Kode Pembayaran</th>
                            <th class="px-4 py-3">Kode Penyewaan</th>
                            <th class="px-4 py-3">Nama Penyewa</th>
                            <th class="px-4 py-3 text-center">Metode</th>
                            <th class="px-4 py-3 text-right">Jumlah Bayar</th>
                            <th class="px-4 py-3 text-center">Tgl Bayar</th>
                            <th class="px-4 py-3 text-center">Bukti</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($pembayarans as $index => $item)
                            @php
                                $namaPenyewa    = $item->penyewaan->user->name ?? $item->penyewaan->user->nama ?? 'Pengguna';
                                $kodeSewa       = $item->penyewaan->kode_penyewaan ?? '-';
                                $searchKey      = strtolower($item->kode_pembayaran . ' ' . $kodeSewa . ' ' . $namaPenyewa);
                                $isMenunggu     = in_array($item->status, ['pending', 'menunggu_verifikasi']);
                                $isLunas        = in_array($item->status, ['lunas', 'terverifikasi']);
                                $kategoriFilter = $isMenunggu ? 'menunggu' : ($isLunas ? 'lunas' : 'ditolak');
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition"
                                x-show="(searchQuery === '' || '{{ addslashes($searchKey) }}'.includes(searchQuery.toLowerCase())) && (filterStatus === '' || filterStatus === '{{ $kategoriFilter }}')">
                                <td class="px-4 py-3 text-center text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-mono font-semibold text-emerald-700 whitespace-nowrap">
                                    {{ $item->kode_pembayaran }}
                                </td>
                                <td class="px-4 py-3 font-mono text-gray-700 whitespace-nowrap">
                                    @if($item->penyewaan)
                                        <a href="{{ route('penyewaan.show', $item->penyewaan->id) }}" class="hover:underline text-emerald-700 font-medium">
                                            {{ $kodeSewa }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $namaPenyewa }}</td>
                                <td class="px-4 py-3 text-center uppercase text-xs font-bold text-gray-600">
                                    <span class="px-2 py-0.5 rounded bg-gray-100 border">
                                        {{ $item->metode_pembayaran }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-800 whitespace-nowrap">
                                    Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center text-gray-600 text-xs whitespace-nowrap">
                                    {{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y, H:i') : ($item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') : '-') }}
                                </td>
                                
                                <!-- Bukti Bayar Preview Button -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if($item->bukti_bayar)
                                        <button type="button" @click="
                                            openModalBukti = true;
                                            imgBukti = '{{ asset('storage/' . $item->bukti_bayar) }}';
                                            kodeBayar = '{{ $item->kode_pembayaran }}';
                                        " class="px-2.5 py-1 text-xs bg-blue-50 text-blue-700 border border-blue-200 rounded-lg hover:bg-blue-100 transition inline-flex items-center gap-1">
                                            <i class="bi bi-image"></i> Lihat
                                        </button>
                                    @else
                                        <span class="text-xs text-gray-400 italic">{{ strtoupper($item->metode_pembayaran) === 'COD' ? 'Bayar di Basecamp' : 'Tidak ada' }}</span>
                                    @endif
                                </td>

                                <!-- Status Badge -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if($isMenunggu)
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($isLunas)
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 capitalize">
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi Verifikasi / Tolak -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if($isMenunggu)
                                        <div class="flex justify-center items-center gap-1">
                                            <button type="button" @click="
                                                openVerifikasi = true;
                                                bayarId = '{{ $item->id }}';
                                                kodeBayarVerif = '{{ $item->kode_pembayaran }}';
                                                statusVerifikasi = 'lunas';
                                                catatanAdmin = '';
                                            " class="px-2.5 py-1 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition" title="Verifikasi Lunas">
                                                <i class="bi bi-check-lg"></i> Lunas
                                            </button>
                                            <button type="button" @click="
                                                openVerifikasi = true;
                                                bayarId = '{{ $item->id }}';
                                                kodeBayarVerif = '{{ $item->kode_pembayaran }}';
                                                statusVerifikasi = 'ditolak';
                                                catatanAdmin = '';
                                            " class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Tolak Pembayaran">
                                                <i class="bi bi-x-circle-fill text-base"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-8 text-gray-400">Belum ada transaksi pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL PREVIEW BUKTI BAYAR -->
        <div x-show="openModalBukti" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openModalBukti = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 relative">
                <button @click="openModalBukti = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg text-lg"></i>
                </button>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Bukti Pembayaran</h3>
                <p class="text-xs text-gray-500 mb-4">Kode Transaksi: <span class="font-mono font-semibold text-emerald-600" x-text="kodeBayar"></span></p>
                <div class="border rounded-lg overflow-hidden bg-gray-50 flex items-center justify-center min-h-[250px]">
                    <img :src="imgBukti" alt="Bukti Transfer"
                        onerror="this.src='{{ asset('hopewell/assets/images/sipencamp.png') }}'"
                        class="max-h-[400px] object-contain w-full">
                </div>
            </div>
        </div>

        <!-- MODAL KONFIRMASI VERIFIKASI / TOLAK -->
        <div x-show="openVerifikasi" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openVerifikasi = false" class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Konfirmasi Status Pembayaran</h3>
                <p class="text-xs font-mono text-gray-500 mb-3" x-text="kodeBayarVerif"></p>

                <p class="text-sm text-gray-600 mb-4">
                    Apakah Anda yakin ingin mengubah status pembayaran ini menjadi
                    <strong class="uppercase"
                        :class="statusVerifikasi === 'lunas' ? 'text-emerald-600' : 'text-rose-600'"
                        x-text="statusVerifikasi"></strong>?
                </p>

                <form :action="'/pembayaran/' + bayarId + '/verifikasi'" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" :value="statusVerifikasi">

                    <!-- Input alasan khusus jika status Ditolak -->
                    <div x-show="statusVerifikasi === 'ditolak'" class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan Penolakan (Tampil ke Penyewa)</label>
                        <textarea name="catatan_admin" x-model="catatanAdmin" rows="2"
                            placeholder="Misal: Bukti transfer buram atau nominal kurang..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-rose-500 outline-none"></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="openVerifikasi = false"
                            class="px-4 py-2 text-sm text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white rounded-lg transition"
                            :class="statusVerifikasi === 'lunas' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700'"
                            x-text="statusVerifikasi === 'lunas' ? 'Verifikasi Lunas' : 'Tolak Pembayaran'">
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- SWEETALERT2 TOAST NOTIFICATION -->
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