@extends('layouts.frontend')

@section('content')

<!-- 1. BANNER DAFTAR PERALATAN -->
<section class="position-relative text-white text-center d-flex align-items-center justify-content-center sipen-cat-hero"
    style="background: linear-gradient(rgba(15, 35, 30, 0.72), rgba(15, 35, 30, 0.85)), url('https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;">
    <div class="container px-3" data-aos="fade-up">
        <h1 class="fw-bold mb-1 mb-md-2 text-white sipen-cat-hero-title">Daftar Peralatan</h1>
        <p class="text-light mb-0 sipen-cat-hero-sub">Cari peralatan camping terawat dan murah di sini</p>
    </div>
</section>

<!-- 2. FLOATING DATE & DURATION BAR (KOMPAK 2 KOLOM DI HP) -->
<div class="container position-relative px-3 px-md-4 sipen-cat-booking-wrap" style="z-index: 10; max-width: 960px;" data-aos="fade-up">
    <form action="{{ route('katalog.products') }}" method="GET" class="bg-white p-3 p-md-4 rounded-4 shadow-lg border">
        <div class="row g-2 g-md-3 align-items-end">
            <!-- 1. Tgl Ambil -->
            <div class="col-7 col-md-3">
                <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Tgl Ambil</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 py-1 py-md-2 px-2"><i class="bi bi-calendar-event text-success"></i></span>
                    <input type="date" id="tglAmbilProd" name="tgl_ambil" class="form-control bg-light border-start-0 fw-semibold py-1 py-md-2 px-2" style="font-size: 0.78rem;" value="{{ session('tgl_ambil', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <!-- 2. Durasi -->
            <div class="col-5 col-md-2">
                <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Durasi</label>
                <select id="durasiProd" name="durasi" class="form-select form-select-sm bg-light fw-semibold py-1 py-md-2" style="font-size: 0.78rem;">
                    @for ($d = 1; $d <= 14; $d++)
                        <option value="{{ $d }}" {{ session('durasi', 2) == $d ? 'selected' : '' }}>{{ $d }} Hari</option>
                    @endfor
                </select>
            </div>

            <!-- 3. Maks. Pengembalian -->
            <div class="col-6 col-md-3">
                <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Maks. Pengembalian</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 py-1 py-md-2 px-2"><i class="bi bi-calendar-check text-success"></i></span>
                    <input type="text" id="tglKembaliTeksProd" class="form-control bg-light border-start-0 fw-semibold text-dark py-1 py-md-2 px-2" style="font-size: 0.76rem;" readonly>
                    <input type="hidden" id="tglKembaliValProd" name="tgl_kembali">
                </div>
            </div>

            <!-- 4. Cari Barang + Ikon Kaca Pembesar Menyatu -->
            <div class="col-6 col-md-4">
                <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Cari Peralatan</label>
                <div class="input-group input-group-sm">
                    <input type="text" id="inputCariBarang" name="search" class="form-control bg-light py-1 py-md-2 ps-2 ps-md-3" style="font-size: 0.78rem;" placeholder="Tenda, carrier..." value="{{ $search ?? '' }}" onkeyup="filterKatalog()">
                    <button type="submit" class="btn btn-success px-2 px-md-3 py-1 py-md-2 d-flex align-items-center justify-content-center" title="Cari & Simpan Jadwal">
                        <i class="bi bi-search" style="font-size: 0.82rem;"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- 3. KONTEN UTAMA: SIDEBAR KATEGORI + GRID BARANG -->
<section class="py-3 py-md-5 bg-white">
    <div class="container px-3 px-md-4" style="max-width: 1260px;">
        @php
            $daftarKategori = collect(['Paket Hemat'])
                ->merge($kategoriList->pluck('nama_kategori'))
                ->unique()
                ->values();
        @endphp

        <div class="row g-3 g-lg-4">
            <!-- SIDEBAR KATEGORI CHECKBOX (Dilipat rapi di HP, terbuka penuh di Desktop) -->
            <div class="col-lg-3">
                <div class="card border rounded-4 p-2 p-md-3 shadow-sm sipen-cat-sidebar">
                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-link text-dark fw-bold text-decoration-none p-0 d-flex align-items-center gap-2 d-lg-none"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseKategoriMobile"
                            aria-expanded="false" aria-controls="collapseKategoriMobile" style="font-size: 0.85rem;">
                            <i class="bi bi-sliders text-success"></i>
                            <span>Filter Kategori</span>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <h6 class="fw-bold mb-0 d-none d-lg-block" style="font-size: 0.9rem;">Kategori</h6>
                        <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none p-0" style="font-size: 0.75rem;" onclick="resetFilter()">Reset</button>
                    </div>
                    
                    <div class="collapse d-lg-block mt-2 mt-lg-3 pt-2 pt-lg-2 border-top" id="collapseKategoriMobile">
                        <div class="row row-cols-2 row-cols-lg-1 g-1 g-lg-2">
                            @foreach ($daftarKategori as $idx => $kat)
                                <div class="col">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input kat-checkbox" type="checkbox" value="{{ $kat }}" id="katCheck{{ $idx }}" {{ ($kategori ?? '') == $kat ? 'checked' : '' }} onchange="filterKatalog()">
                                        <label class="form-check-label text-muted text-truncate d-block" style="font-size: 0.78rem; cursor: pointer;" for="katCheck{{ $idx }}">
                                            {{ $kat }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- AREA PENCARIAN & GRID BARANG (Kanan) -->
            <div class="col-lg-9">
                <!-- Grid Produk -->
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-md-3" id="gridKatalog">
                    {{-- 1. TAMPILKAN PAKET HEMAT DARI DATABASE --}}
                    @foreach ($paketList as $pkt)
                        @php
                            $fotoPkt = $pkt->foto
                                ? (str_starts_with($pkt->foto, 'hopewell/') ? asset($pkt->foto) : asset('storage/' . $pkt->foto))
                                : asset('hopewell/assets/images/tendaki-borneo-4.jpg');
                        @endphp
                        <div class="col item-katalog" data-kategori="Paket Hemat" data-nama="{{ strtolower($pkt->nama_paket) }}">
                            <div class="card h-100 border shadow-sm rounded-3 rounded-md-4 p-2 bg-white">
                                <div class="rounded-3 p-1 p-md-2 mb-1 mb-md-2 d-flex align-items-center justify-content-center sipen-cat-img-box">
                                    <img src="{{ $fotoPkt }}" alt="{{ $pkt->nama_paket }}" class="img-fluid sipen-cat-img" style="object-fit: contain;">
                                </div>
                                <div class="card-body p-1 p-md-2 d-flex flex-column text-start">
                                    <h6 class="fw-bold text-dark mb-1 sipen-cat-title text-truncate" title="{{ $pkt->nama_paket }}">{{ $pkt->nama_paket }}</h6>
                                    <p class="text-muted mb-2 sipen-cat-desc">{{ $pkt->deskripsi }}</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center pt-1 pt-md-2 border-top mt-auto">
                                        <span class="fw-bold text-dark sipen-cat-price">Rp {{ number_format($pkt->harga_paket, 0, ',', '.') }}</span>
                                        <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="id" value="paket_{{ $pkt->id }}">
                                            <input type="hidden" name="paket_id" value="{{ $pkt->id }}">
                                            <input type="hidden" name="name" value="{{ $pkt->nama_paket }}">
                                            <input type="hidden" name="price" value="{{ $pkt->harga_paket }}">
                                            <button type="submit" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm sipen-cat-add-btn" title="Tambah ke Keranjang">
                                                <i class="bi bi-plus-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- 2. TAMPILKAN PERALATAN SATUAN DARI DATABASE --}}
                    @foreach ($peralatanList as $item)
                        @php
                            $namaKat = $item->kategori->nama_kategori ?? 'Lainnya';
                            $fotoAlat = $item->foto
                                ? (str_starts_with($item->foto, 'hopewell/') ? asset($item->foto) : asset('storage/' . $item->foto))
                                : asset('hopewell/assets/images/tendaki-borneo-4.jpg');
                        @endphp
                        <div class="col item-katalog" data-kategori="{{ $namaKat }}" data-nama="{{ strtolower($item->nama_peralatan) }}">
                            <div class="card h-100 border shadow-sm rounded-3 rounded-md-4 p-2 bg-white">
                                <div class="rounded-3 p-1 p-md-2 mb-1 mb-md-2 d-flex align-items-center justify-content-center sipen-cat-img-box">
                                    <img src="{{ $fotoAlat }}" alt="{{ $item->nama_peralatan }}" class="img-fluid sipen-cat-img" style="object-fit: contain;">
                                </div>
                                <div class="card-body p-1 p-md-2 d-flex flex-column text-start">
                                    <h6 class="fw-bold text-dark mb-1 sipen-cat-title text-truncate" title="{{ $item->nama_peralatan }}">{{ $item->nama_peralatan }}</h6>
                                    <p class="text-muted mb-2 sipen-cat-desc">{{ $item->deskripsi ?? 'Stok tersedia: ' . $item->stok_tersedia }}</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center pt-1 pt-md-2 border-top mt-auto">
                                        <span class="fw-bold text-dark sipen-cat-price">Rp {{ number_format($item->harga_sewa_harian, 0, ',', '.') }}</span>
                                        @if ($item->stok_tersedia > 0)
                                            <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="id" value="alat_{{ $item->id }}">
                                                <input type="hidden" name="peralatan_id" value="{{ $item->id }}">
                                                <input type="hidden" name="name" value="{{ $item->nama_peralatan }}">
                                                <input type="hidden" name="price" value="{{ $item->harga_sewa_harian }}">
                                                <button type="submit" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm sipen-cat-add-btn" title="Tambah ke Keranjang">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">Habis</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pesan jika pencarian kosong -->
                <div id="pesanKosong" class="text-center py-5 text-muted" style="display: none;">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="small mb-0">Tidak ada peralatan yang cocok dengan filter atau pencarian Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Default Desktop */
    .sipen-cat-hero {
        min-height: 290px;
        padding-bottom: 55px;
    }
    .sipen-cat-hero-title {
        font-size: 2.3rem;
    }
    .sipen-cat-hero-sub {
        font-size: 0.9rem;
    }
    .sipen-cat-booking-wrap {
        margin-top: -48px;
    }
    .sipen-cat-img-box {
        height: 150px;
    }
    .sipen-cat-img {
        max-height: 135px;
    }
    .sipen-cat-title {
        font-size: 0.85rem;
        line-height: 1.3;
    }
    .sipen-cat-desc {
        font-size: 0.72rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .sipen-cat-price {
        font-size: 0.9rem;
    }
    .sipen-cat-add-btn {
        width: 30px;
        height: 30px;
        font-size: 0.78rem;
        padding: 0;
    }

    @media (min-width: 992px) {
        .sipen-cat-sidebar {
            position: sticky;
            top: 85px;
            z-index: 1;
        }
    }

    /* Kompak Khusus Layar HP (< 768px) */
    @media (max-width: 767.98px) {
        .sipen-cat-hero {
            min-height: 170px;
            padding-top: 18px;
            padding-bottom: 38px;
        }
        .sipen-cat-hero-title {
            font-size: 1.45rem;
        }
        .sipen-cat-hero-sub {
            font-size: 0.76rem;
        }
        .sipen-cat-booking-wrap {
            margin-top: -28px;
        }
        .sipen-cat-img-box {
            height: 85px;
        }
        .sipen-cat-img {
            max-height: 78px;
        }
        .sipen-cat-title {
            font-size: 0.78rem;
        }
        .sipen-cat-desc {
            font-size: 0.68rem;
            -webkit-line-clamp: 1;
        }
        .sipen-cat-price {
            font-size: 0.8rem;
        }
        .sipen-cat-add-btn {
            width: 24px;
            height: 24px;
            font-size: 0.7rem;
        }
    }
</style>

<script>
    // 1. Filter Kategori (Multi-Checkbox) & Pencarian Real-time
    function filterKatalog() {
        const checkedBoxes = Array.from(document.querySelectorAll('.kat-checkbox:checked')).map(cb => cb.value);
        const keyword = document.getElementById('inputCariBarang').value.toLowerCase().trim();
        const items = document.querySelectorAll('.item-katalog');
        let jumlahTampil = 0;

        items.forEach(item => {
            const kat = item.getAttribute('data-kategori');
            const nama = item.getAttribute('data-nama');

            const cocokKategori = (checkedBoxes.length === 0 || checkedBoxes.includes(kat));
            const cocokNama = nama.includes(keyword);

            if (cocokKategori && cocokNama) {
                item.style.display = '';
                jumlahTampil++;
            } else {
                item.style.display = 'none';
            }
        });

        document.getElementById('pesanKosong').style.display = (jumlahTampil === 0) ? 'block' : 'none';
    }

    function resetFilter() {
        document.querySelectorAll('.kat-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('inputCariBarang').value = '';
        filterKatalog();
    }

    // 2. Kalkulator Tanggal Pengembalian + Simpan Otomatis ke Session
    document.addEventListener('DOMContentLoaded', function () {
        filterKatalog();

        const inputAmbil = document.getElementById('tglAmbilProd');
        const selectDurasi = document.getElementById('durasiProd');
        const outputTeks = document.getElementById('tglKembaliTeksProd');
        const outputVal = document.getElementById('tglKembaliValProd');

        function updatePengembalianProd(simpanKeServer = false) {
            if (!inputAmbil.value) return;
            const [tahun, bulan, hari] = inputAmbil.value.split('-').map(Number);
            const durasi = parseInt(selectDurasi.value, 10) || 1;
            const tglKembali = new Date(tahun, bulan - 1, hari + durasi);

            const opsi = { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' };
            const teksKembali = tglKembali.toLocaleDateString('id-ID', opsi);
            outputTeks.value = teksKembali;
            outputVal.value = teksKembali;

            if (simpanKeServer) {
                fetch("{{ route('cart.set_jadwal') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tgl_ambil: inputAmbil.value,
                        durasi: durasi,
                        tgl_kembali: teksKembali
                    })
                });
            }
        }

        inputAmbil.addEventListener('change', () => updatePengembalianProd(true));
        selectDurasi.addEventListener('change', () => updatePengembalianProd(true));
        updatePengembalianProd(false);
    });
</script>

@endsection