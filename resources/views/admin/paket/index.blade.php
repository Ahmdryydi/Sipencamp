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

    @php
        $katalogAlatJson = $peralatans->mapWithKeys(fn($p) => [
            $p->id => [
                'nama'  => $p->nama_peralatan,
                'kode'  => $p->kode_peralatan,
                'harga' => (float) $p->harga_sewa_harian,
            ]
        ]);
    @endphp

    <!-- Main Wrapper Alpine.js -->
    <div x-data="{ 
        searchQuery: '',
        filterStatus: '',
        openCreate: false, 
        openEdit: false, 
        openDetail: false,
        katalogAlat: {{ Js::from($katalogAlatJson) }},

        // State Create Builder
        createKode: '',
        createNama: '',
        createHarga: '',
        createStatus: 'aktif',
        createDeskripsi: '',
        createAutoDesc: true,
        createItems: [{ peralatan_id: '', jumlah: 1 }],

        // State Detail
        detailKode: '',
        detailNama: '',
        detailHarga: '',
        detailHargaNormal: '',
        detailStatus: '',
        detailDeskripsi: '',
        detailFoto: '',
        detailItems: [],

        // State Edit Builder
        editId: null, 
        editKode: '',
        editNama: '', 
        editHarga: '',
        editStatus: 'aktif',
        editDeskripsi: '',
        editAutoDesc: false,
        editFotoPreview: '',
        editItems: [],

        hitungTotalNormal(items) {
            return items.reduce((total, row) => {
                const alat = this.katalogAlat[row.peralatan_id];
                const qty = parseInt(row.jumlah) || 0;
                return total + (alat ? alat.harga * qty : 0);
            }, 0);
        },

        formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        },

        generateDeskripsi(items) {
            return items
                .filter(row => row.peralatan_id && this.katalogAlat[row.peralatan_id] && (parseInt(row.jumlah) || 0) > 0)
                .map(row => `${parseInt(row.jumlah)}x ${this.katalogAlat[row.peralatan_id].nama}`)
                .join(', ');
        },

        bukaModalCreate() {
            this.createKode = '';
            this.createNama = '';
            this.createHarga = '';
            this.createStatus = 'aktif';
            this.createDeskripsi = '';
            this.createAutoDesc = true;
            this.createItems = [{ peralatan_id: '', jumlah: 1 }];
            this.openCreate = true;
        },

        bukaModalEdit(data) {
            this.editId = data.id;
            this.editKode = data.kode;
            this.editNama = data.nama;
            this.editHarga = data.harga;
            this.editStatus = data.status;
            this.editDeskripsi = data.deskripsi;
            this.editAutoDesc = false;
            this.editFotoPreview = data.foto;
            this.editItems = data.items.length > 0
                ? data.items.map(i => ({ peralatan_id: String(i.peralatan_id), jumlah: Number(i.jumlah) }))
                : [{ peralatan_id: '', jumlah: 1 }];
            this.openEdit = true;
        }
    }">

        <!-- Page Header -->
        <div class="page-header flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Paket Sewa Camping</h1>
                <p class="text-gray-500 text-sm">Gabungkan beberapa peralatan menjadi paket bundling dan tentukan harga hematnya.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <div class="font-bold mb-1">Periksa kembali input paket:</div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Table Container Card -->
        <div class="table-card-custom bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header Controls -->
            <div class="table-header-control flex flex-wrap justify-between items-center gap-3 p-4 border-b">
                <!-- Search bar -->
                <div class="relative w-full sm:w-72">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" x-model="searchQuery"
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                        placeholder="Cari Kode, Nama Paket, atau Alat...">
                </div>

                <!-- Filter & Tombol Tambah -->
                <div class="flex items-center gap-2">
                    <select x-model="filterStatus" class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>

                    <button @click="bukaModalCreate()" type="button" title="Tambah Paket Sewa"
                        class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 active:scale-95 transition-all shadow-sm cursor-pointer inline-flex items-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Paket</span>
                    </button>
                </div>
            </div>

            <!-- Responsive Table Wrapper -->
            <div class="table-responsive overflow-x-auto">
                <table class="table-custom w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider border-b">
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3 w-20 text-center">Foto</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Paket &amp; Komposisi Alat</th>
                            <th class="px-4 py-3">Harga Paket / Hari</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($pakets as $index => $item)
                            @php
                                $paketItems = $item->items;
                                $hargaNormal = $paketItems->sum(fn($pi) => $pi->harga_sewa_harian * $pi->jumlah);
                                $searchKey = strtolower($item->kode_paket . ' ' . $item->nama_paket . ' ' . ($item->deskripsi ?? ''));
                                $deskClean = str_replace(["\r\n", "\r", "\n"], ' ', $item->deskripsi ?? '');
                                $fotoUrl = $item->foto
                                    ? (str_starts_with($item->foto, 'hopewell/') ? asset($item->foto) : asset('storage/' . $item->foto))
                                    : '';
                                $editPayload = [
                                    'id'        => $item->id,
                                    'kode'      => $item->kode_paket,
                                    'nama'      => $item->nama_paket,
                                    'harga'     => (float) $item->harga_paket,
                                    'status'    => $item->status,
                                    'deskripsi' => $deskClean,
                                    'foto'      => $fotoUrl,
                                    'items'     => $paketItems->map(fn($pi) => [
                                        'peralatan_id' => $pi->peralatan_id,
                                        'jumlah'       => $pi->jumlah,
                                        'nama'         => $pi->nama_peralatan,
                                        'harga'        => (float) $pi->harga_sewa_harian,
                                    ])->values(),
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition"
                                x-show="(searchQuery === '' || '{{ addslashes($searchKey) }}'.includes(searchQuery.toLowerCase())) && (filterStatus === '' || filterStatus === '{{ $item->status }}')">
                                <!-- Nomor Urut -->
                                <td class="text-center px-4 py-3 text-gray-500">{{ $index + 1 }}</td>

                                <!-- Foto Paket -->
                                <td class="px-4 py-3 text-center">
                                    @if($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="Foto {{ $item->nama_paket }}"
                                            onerror="this.src='{{ asset('hopewell/assets/images/sipencamp.png') }}'"
                                            class="w-12 h-12 object-cover rounded-lg mx-auto border">
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 border rounded-lg flex items-center justify-center text-xs text-gray-400 mx-auto">
                                            No Img
                                        </div>
                                    @endif
                                </td>

                                <!-- Kode Paket -->
                                <td class="px-4 py-3 font-mono text-sm text-gray-600 whitespace-nowrap">{{ $item->kode_paket }}</td>

                                <!-- Nama Paket & Komposisi Item -->
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-800">{{ $item->nama_paket }}</div>
                                    @if($paketItems->count() > 0)
                                        <div class="flex flex-wrap gap-1 mt-1.5">
                                            @foreach($paketItems as $pi)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-gray-100 text-gray-700 border border-gray-200">
                                                    {{ $pi->jumlah }}x {{ $pi->nama_peralatan }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-xs text-gray-500 truncate max-w-md mt-0.5">{{ $item->deskripsi ?? '-' }}</div>
                                    @endif
                                </td>

                                <!-- Harga Paket vs Harga Normal -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-bold text-emerald-600">
                                        Rp {{ number_format($item->harga_paket, 0, ',', '.') }}
                                    </div>
                                    @if($hargaNormal > $item->harga_paket)
                                        <div class="text-[11px] text-gray-400 line-through">
                                            Normal: Rp {{ number_format($hargaNormal, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Status Paket -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if($item->status == 'aktif')
                                        <span class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-100 rounded-full">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold text-rose-700 bg-rose-100 rounded-full">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi / Tombol -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-1">
                                        <!-- Tombol Detail -->
                                        <button type="button"
                                            class="p-1.5 text-gray-600 hover:text-emerald-600 hover:bg-gray-100 rounded-lg transition"
                                            title="Detail Paket" @click='
                                                openDetail = true;
                                                detailKode = @json($item->kode_paket);
                                                detailNama = @json($item->nama_paket);
                                                detailHarga = "Rp {{ number_format($item->harga_paket, 0, ",", ".") }}";
                                                detailHargaNormal = "{{ $hargaNormal > 0 ? "Rp " . number_format($hargaNormal, 0, ",", ".") : "-" }}";
                                                detailStatus = "{{ ucfirst($item->status) }}";
                                                detailDeskripsi = @json($deskClean ?: "-");
                                                detailFoto = @json($fotoUrl);
                                                detailItems = @json($editPayload["items"]);
                                            '>
                                            <i class="bi bi-eye text-lg"></i>
                                        </button>

                                        <!-- Tombol Edit -->
                                        <button type="button"
                                            class="p-1.5 text-gray-600 hover:text-amber-600 hover:bg-gray-100 rounded-lg transition"
                                            title="Edit Paket" @click='bukaModalEdit(@json($editPayload))'>
                                            <i class="bi bi-pencil text-lg"></i>
                                        </button>

                                        <!-- Form & Tombol Hapus -->
                                        <form id="form-delete-{{ $item->id }}"
                                            action="{{ route('paket.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="konfirmasiHapus('{{ $item->id }}')"
                                                class="p-1.5 text-gray-600 hover:text-rose-600 hover:bg-gray-100 rounded-lg transition"
                                                title="Hapus Paket">
                                                <i class="bi bi-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada data paket sewa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Info -->
            <div class="table-footer-control flex justify-between items-center p-4 border-t bg-gray-50/40">
                <span class="text-gray-500 text-xs">Total {{ $pakets->count() }} paket sewa terdaftar</span>
            </div>
        </div>

        <!-- MODAL DETAIL PAKET -->
        <div x-show="openDetail" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openDetail = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 transform transition-all max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Detail Paket Sewa</h3>
                <div class="space-y-3">
                    <template x-if="detailFoto">
                        <div class="mb-3 text-center bg-gray-50 rounded-lg border p-2">
                            <img :src="detailFoto" class="h-40 mx-auto object-contain rounded">
                        </div>
                    </template>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="font-medium text-gray-500 text-xs uppercase">Kode Paket</label>
                            <p class="font-semibold text-gray-800 font-mono" x-text="detailKode"></p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-500 text-xs uppercase">Status</label>
                            <p class="font-semibold text-gray-800" x-text="detailStatus"></p>
                        </div>
                    </div>
                    <div>
                        <label class="font-medium text-gray-500 text-xs uppercase">Nama Paket</label>
                        <p class="font-semibold text-gray-800 text-base" x-text="detailNama"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4 bg-emerald-50/70 p-3 rounded-lg border border-emerald-100">
                        <div>
                            <label class="font-medium text-gray-500 text-xs uppercase">Harga Paket</label>
                            <p class="font-bold text-emerald-700 text-lg" x-text="detailHarga"></p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-500 text-xs uppercase">Total Harga Normal</label>
                            <p class="font-semibold text-gray-600 text-base" x-text="detailHargaNormal"></p>
                        </div>
                    </div>
                    <div>
                        <label class="font-medium text-gray-500 text-xs uppercase">Peralatan di Dalam Paket</label>
                        <div class="mt-1.5 border border-gray-200 rounded-lg divide-y divide-gray-100 bg-gray-50/50">
                            <template x-for="(it, idx) in detailItems" :key="idx">
                                <div class="flex justify-between items-center px-3 py-2 text-sm">
                                    <span class="font-medium text-gray-800">
                                        <span class="text-emerald-700 font-bold" x-text="it.jumlah + 'x'"></span>
                                        <span x-text="it.nama"></span>
                                    </span>
                                    <span class="text-xs text-gray-500" x-text="formatRupiah(it.harga * it.jumlah)"></span>
                                </div>
                            </template>
                            <template x-if="detailItems.length === 0">
                                <div class="px-3 py-2 text-xs text-gray-400">Belum ada rincian item terhubung.</div>
                            </template>
                        </div>
                    </div>
                    <div>
                        <label class="font-medium text-gray-500 text-xs uppercase">Keterangan Tambahan</label>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-200 mt-1 text-sm" x-text="detailDeskripsi"></p>
                    </div>
                </div>
                <div class="flex justify-end mt-6">
                    <button type="button" @click="openDetail = false"
                        class="px-4 py-2 font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH PAKET -->
        <div x-show="openCreate" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openCreate = false" class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 transform transition-all max-h-[92vh] overflow-y-auto">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Buat Paket Sewa Baru</h3>
                    <button type="button" @click="openCreate = false" class="text-gray-400 hover:text-gray-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form action="{{ route('paket.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Paket</label>
                                <input type="text" name="kode_paket" x-model="createKode" placeholder="PKT-005" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket</label>
                                <input type="text" name="nama_paket" x-model="createNama" required placeholder="Misal: Paket Pendakian 3 Orang"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <!-- PILIH GABUNGAN PERALATAN -->
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/70">
                            <div class="flex justify-between items-center mb-2.5">
                                <label class="text-sm font-bold text-gray-800">
                                    <i class="bi bi-box-seam text-emerald-600 mr-1"></i> Gabungkan Peralatan ke Paket
                                </label>
                                <button type="button"
                                    @click="createItems.push({ peralatan_id: '', jumlah: 1 })"
                                    class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 rounded-lg transition inline-flex items-center gap-1">
                                    <i class="bi bi-plus-circle"></i> Tambah Barang
                                </button>
                            </div>

                            <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                <template x-for="(row, index) in createItems" :key="index">
                                    <div class="grid grid-cols-12 gap-2 items-center bg-white p-2 rounded-lg border border-gray-200">
                                        <div class="col-span-7">
                                            <select :name="'items[' + index + '][peralatan_id]'" x-model="row.peralatan_id"
                                                @change="if (createAutoDesc) createDeskripsi = generateDeskripsi(createItems)"
                                                required
                                                class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                                                <option value="">-- Pilih Peralatan --</option>
                                                @foreach($peralatans as $alat)
                                                    <option value="{{ $alat->id }}">
                                                        {{ $alat->kode_peralatan }} - {{ $alat->nama_peralatan }} (Rp {{ number_format($alat->harga_sewa_harian, 0, ',', '.') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-span-2">
                                            <input type="number" :name="'items[' + index + '][jumlah]'" x-model.number="row.jumlah"
                                                @input="if (createAutoDesc) createDeskripsi = generateDeskripsi(createItems)"
                                                min="1" required placeholder="Qty"
                                                class="w-full px-2 py-1.5 border border-gray-300 rounded-lg text-xs text-center focus:ring-2 focus:ring-emerald-500 outline-none">
                                        </div>
                                        <div class="col-span-2 text-right text-xs font-semibold text-gray-600"
                                            x-text="row.peralatan_id && katalogAlat[row.peralatan_id] ? formatRupiah(katalogAlat[row.peralatan_id].harga * (row.jumlah || 0)) : 'Rp 0'">
                                        </div>
                                        <div class="col-span-1 text-center">
                                            <button type="button"
                                                x-show="createItems.length > 1"
                                                @click="createItems.splice(index, 1); if (createAutoDesc) createDeskripsi = generateDeskripsi(createItems)"
                                                class="text-rose-500 hover:text-rose-700 p-1" title="Hapus Baris">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Ringkasan Kalkulasi Harga Normal vs Harga Paket -->
                            <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap justify-between items-center gap-2 text-xs">
                                <div>
                                    <span class="text-gray-500">Total Harga Sewa Normal:</span>
                                    <span class="font-bold text-gray-800 text-sm ml-1" x-text="formatRupiah(hitungTotalNormal(createItems))"></span>
                                </div>
                                <button type="button"
                                    @click="createHarga = hitungTotalNormal(createItems)"
                                    class="text-emerald-700 hover:underline font-semibold">
                                    Salin ke Harga Paket &rarr;
                                </button>
                            </div>
                        </div>

                        <!-- PENENTUAN HARGA PAKET & STATUS -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Paket Hemat (Rp / Hari)</label>
                                <input type="number" name="harga_paket" x-model="createHarga" required min="0" placeholder="Misal: 85000"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm font-bold text-emerald-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                                <template x-if="hitungTotalNormal(createItems) > 0 && Number(createHarga) > 0">
                                    <p class="text-[11px] mt-1"
                                       :class="hitungTotalNormal(createItems) >= Number(createHarga) ? 'text-emerald-600' : 'text-amber-600'"
                                       x-text="hitungTotalNormal(createItems) >= Number(createHarga)
                                            ? 'Hemat ' + formatRupiah(hitungTotalNormal(createItems) - Number(createHarga)) + ' dari harga satuan!'
                                            : 'Harga paket lebih tinggi ' + formatRupiah(Number(createHarga) - hitungTotalNormal(createItems)) + ' dari satuan.'">
                                    </p>
                                </template>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Tampil</label>
                                <select name="status" x-model="createStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                                    <option value="aktif">Aktif (Tampil di Katalog User)</option>
                                    <option value="nonaktif">Nonaktif (Sembunyikan)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Paket (Opsional)</label>
                            <input type="file" name="foto" accept="image/*"
                                class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium text-gray-700">Rincian Deskripsi Paket</label>
                                <button type="button"
                                    @click="createDeskripsi = generateDeskripsi(createItems); createAutoDesc = true"
                                    class="text-xs text-emerald-700 hover:underline">
                                    Isi Otomatis dari Daftar Alat
                                </button>
                            </div>
                            <textarea name="deskripsi" x-model="createDeskripsi" @input="createAutoDesc = false" rows="2"
                                placeholder="Otomatis terisi saat memilih peralatan di atas..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6 pt-3 border-t">
                        <button type="button" @click="openCreate = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition cursor-pointer">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition cursor-pointer">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT PAKET -->
        <div x-show="openEdit" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openEdit = false" class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 transform transition-all max-h-[92vh] overflow-y-auto">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Edit Paket Sewa &amp; Komposisi Alat</h3>
                    <button type="button" @click="openEdit = false" class="text-gray-400 hover:text-gray-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form :action="'/paket/' + editId" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Paket</label>
                                <input type="text" name="kode_paket" x-model="editKode" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket</label>
                                <input type="text" name="nama_paket" x-model="editNama" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <!-- EDIT GABUNGAN PERALATAN -->
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/70">
                            <div class="flex justify-between items-center mb-2.5">
                                <label class="text-sm font-bold text-gray-800">
                                    <i class="bi bi-box-seam text-emerald-600 mr-1"></i> Komposisi Peralatan Paket
                                </label>
                                <button type="button"
                                    @click="editItems.push({ peralatan_id: '', jumlah: 1 })"
                                    class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 rounded-lg transition inline-flex items-center gap-1">
                                    <i class="bi bi-plus-circle"></i> Tambah Barang
                                </button>
                            </div>

                            <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                <template x-for="(row, index) in editItems" :key="index">
                                    <div class="grid grid-cols-12 gap-2 items-center bg-white p-2 rounded-lg border border-gray-200">
                                        <div class="col-span-7">
                                            <select :name="'items[' + index + '][peralatan_id]'" x-model="row.peralatan_id"
                                                @change="if (editAutoDesc) editDeskripsi = generateDeskripsi(editItems)"
                                                required
                                                class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                                                <option value="">-- Pilih Peralatan --</option>
                                                @foreach($peralatans as $alat)
                                                    <option value="{{ $alat->id }}">
                                                        {{ $alat->kode_peralatan }} - {{ $alat->nama_peralatan }} (Rp {{ number_format($alat->harga_sewa_harian, 0, ',', '.') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-span-2">
                                            <input type="number" :name="'items[' + index + '][jumlah]'" x-model.number="row.jumlah"
                                                @input="if (editAutoDesc) editDeskripsi = generateDeskripsi(editItems)"
                                                min="1" required
                                                class="w-full px-2 py-1.5 border border-gray-300 rounded-lg text-xs text-center focus:ring-2 focus:ring-emerald-500 outline-none">
                                        </div>
                                        <div class="col-span-2 text-right text-xs font-semibold text-gray-600"
                                            x-text="row.peralatan_id && katalogAlat[row.peralatan_id] ? formatRupiah(katalogAlat[row.peralatan_id].harga * (row.jumlah || 0)) : 'Rp 0'">
                                        </div>
                                        <div class="col-span-1 text-center">
                                            <button type="button"
                                                x-show="editItems.length > 1"
                                                @click="editItems.splice(index, 1); if (editAutoDesc) editDeskripsi = generateDeskripsi(editItems)"
                                                class="text-rose-500 hover:text-rose-700 p-1" title="Hapus Baris">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap justify-between items-center gap-2 text-xs">
                                <div>
                                    <span class="text-gray-500">Total Harga Sewa Normal:</span>
                                    <span class="font-bold text-gray-800 text-sm ml-1" x-text="formatRupiah(hitungTotalNormal(editItems))"></span>
                                </div>
                                <button type="button"
                                    @click="editHarga = hitungTotalNormal(editItems)"
                                    class="text-emerald-700 hover:underline font-semibold">
                                    Salin ke Harga Paket &rarr;
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Paket Hemat (Rp / Hari)</label>
                                <input type="number" name="harga_paket" x-model="editHarga" required min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm font-bold text-emerald-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                                <template x-if="hitungTotalNormal(editItems) > 0 && Number(editHarga) > 0">
                                    <p class="text-[11px] mt-1"
                                       :class="hitungTotalNormal(editItems) >= Number(editHarga) ? 'text-emerald-600' : 'text-amber-600'"
                                       x-text="hitungTotalNormal(editItems) >= Number(editHarga)
                                            ? 'Hemat ' + formatRupiah(hitungTotalNormal(editItems) - Number(editHarga)) + ' dari harga satuan!'
                                            : 'Harga paket lebih tinggi ' + formatRupiah(Number(editHarga) - hitungTotalNormal(editItems)) + ' dari satuan.'">
                                    </p>
                                </template>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" x-model="editStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Paket (Opsional)</label>
                            <template x-if="editFotoPreview">
                                <div class="mb-2">
                                    <img :src="editFotoPreview" class="w-16 h-16 object-cover rounded border">
                                </div>
                            </template>
                            <input type="file" name="foto" accept="image/*"
                                class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium text-gray-700">Rincian Deskripsi Paket</label>
                                <button type="button"
                                    @click="editDeskripsi = generateDeskripsi(editItems); editAutoDesc = true"
                                    class="text-xs text-emerald-700 hover:underline">
                                    Sinkronkan Ulang dari Daftar Alat
                                </button>
                            </div>
                            <textarea name="deskripsi" x-model="editDeskripsi" rows="2"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6 pt-3 border-t">
                        <button type="button" @click="openEdit = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition cursor-pointer">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition cursor-pointer">Update Paket</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- SCRIPT SWEETALERT2 TOAST & KONFIRMASI -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('update'))
            Toast.fire({
                icon: 'warning',
                title: "{{ session('update') }}"
            });
        @endif

        @if(session('delete'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('delete') }}"
            });
        @endif

        function konfirmasiHapus(id) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Yakin ingin menghapus paket sewa ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-' + id).submit();
                }
            });
        }
    </script>

@endsection