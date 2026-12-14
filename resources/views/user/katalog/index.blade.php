@extends('layouts.frontend')

@section('content')

    <!-- ============================================
         HERO SECTION & FLOATING BOOKING BAR
    ============================================ -->
    <section class="position-relative text-white d-flex align-items-center sipen-hero-section"
        style="background: linear-gradient(rgba(15, 35, 30, 0.72), rgba(15, 35, 30, 0.85)), url('https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;">
        <div class="container px-3 px-md-4" style="max-width: 1260px;" data-aos="fade-up">
            <div class="col-lg-8">
                <p class="text-success fw-bold mb-1 mb-md-2 sipen-hero-eyebrow">Siap Menjelajah, Tanpa Ribet.</p>
                <h1 class="fw-bold mb-2 mb-md-3 text-white sipen-hero-title">Sewa Gear Outdoor<br>Kini Lebih Mudah!</h1>

                <div class="d-flex flex-wrap gap-2 gap-md-4 text-light sipen-hero-badges">
                    <span><i class="bi bi-check-circle-fill text-success me-1 me-md-2"></i>Stok Terawat & Higienis</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1 me-md-2"></i>Praktis & Cepat</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1 me-md-2"></i>Area Banjarbaru & Sekitarnya</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FLOATING BOOKING BAR (KOMPAK 2 KOLOM DI HP, 4 KOLOM DI DESKTOP) -->
    <div class="container position-relative px-3 px-md-4 sipen-booking-wrap" style="z-index: 10; max-width: 960px;" data-aos="fade-up">
        <form action="#causes" method="GET" class="bg-white p-3 p-md-4 rounded-4 shadow-lg border">
            <div class="row g-2 g-md-3 align-items-end">
                <!-- 1. Tanggal Ambil -->
                <div class="col-7 col-md-3">
                    <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Tgl Ambil</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 py-1 py-md-2 px-2"><i
                                class="bi bi-calendar-event text-success"></i></span>
                        <input type="date" id="tglAmbil" name="tgl_ambil"
                            class="form-control bg-light border-start-0 fw-semibold py-1 py-md-2 px-2" style="font-size: 0.78rem;"
                            value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <!-- 2. Durasi Sewa -->
                <div class="col-5 col-md-2">
                    <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Durasi</label>
                    <select id="durasiSewa" name="durasi" class="form-select form-select-sm bg-light fw-semibold py-1 py-md-2"
                        style="font-size: 0.78rem;">
                        @for ($d = 1; $d <= 14; $d++)
                            <option value="{{ $d }}" {{ $d == 2 ? 'selected' : '' }}>{{ $d }} Hari</option>
                        @endfor
                    </select>
                </div>

                <!-- 3. Maks. Pengembalian (Otomatis) -->
                <div class="col-6 col-md-3">
                    <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Maks. Pengembalian</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 py-1 py-md-2 px-2"><i
                                class="bi bi-calendar-check text-success"></i></span>
                        <input type="text" id="tglKembaliTeks"
                            class="form-control bg-light border-start-0 fw-semibold text-dark py-1 py-md-2 px-2"
                            style="font-size: 0.76rem;" readonly>
                        <input type="hidden" id="tglKembaliVal" name="tgl_kembali">
                    </div>
                </div>

                <!-- 4. Cari Barang + Ikon Kaca Pembesar -->
                <div class="col-6 col-md-4">
                    <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Cari Peralatan</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control bg-light py-1 py-md-2 ps-2 ps-md-3" style="font-size: 0.78rem;"
                            placeholder="Tenda, carrier...">
                        <a href="#causes" class="btn btn-success px-2 px-md-3 py-1 py-md-2 d-flex align-items-center justify-content-center"
                            title="Cari Peralatan">
                            <i class="bi bi-search" style="font-size: 0.82rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputAmbil = document.getElementById('tglAmbil');
            const selectDurasi = document.getElementById('durasiSewa');
            const outputTeks = document.getElementById('tglKembaliTeks');
            const outputVal = document.getElementById('tglKembaliVal');

            function updatePengembalian() {
                if (!inputAmbil.value) return;

                const [tahun, bulan, hari] = inputAmbil.value.split('-').map(Number);
                const durasi = parseInt(selectDurasi.value, 10) || 1;

                const tglKembali = new Date(tahun, bulan - 1, hari + durasi);

                const opsi = { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' };
                outputTeks.value = tglKembali.toLocaleDateString('id-ID', opsi);

                const y = tglKembali.getFullYear();
                const m = String(tglKembali.getMonth() + 1).padStart(2, '0');
                const d = String(tglKembali.getDate()).padStart(2, '0');
                outputVal.value = `${y}-${m}-${d}`;
            }

            inputAmbil.addEventListener('input', updatePengembalian);
            inputAmbil.addEventListener('change', updatePengembalian);
            selectDurasi.addEventListener('change', updatePengembalian);

            updatePengembalian();
        });
    </script>

    <!-- ============================================
         PILIHAN BRAND BERJALAN
    ============================================ -->
    <section id="brand" class="py-4 py-md-5 mt-2 mt-md-3">
        <div class="container px-3 px-md-4" style="max-width: 1260px;" data-aos="fade-up">
            <h4 class="fw-bold text-dark mb-1 sipen-sec-heading">Pilihan Brand</h4>
            <p class="text-muted mb-3 mb-md-4" style="font-size: 0.82rem;">Dipilih dari merek terbaik untuk pengalaman petualangan terbaik.</p>

            @php
                $brands = [
                    ['nama' => 'Consina', 'img' => 'consina.png'],
                    ['nama' => 'Arei Outdoor', 'img' => 'arei.png'],
                    ['nama' => 'Eiger', 'img' => 'eiger.png'],
                    ['nama' => 'Great Outdoor', 'img' => 'great-outdoor.png'],
                    ['nama' => 'Quechua', 'img' => 'quechua.png'],
                    ['nama' => 'The North Face', 'img' => 'tnf.png'],
                    ['nama' => 'Dhaulagiri', 'img' => 'dhaulagiri.png'],
                    ['nama' => 'Speeds', 'img' => 'speeds.png'],
                ];
            @endphp

            <div class="brand-marquee-wrap py-1 py-md-2">
                <div class="brand-marquee-track">
                    @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                        @foreach ($brands as $brand)
                            <div
                                class="brand-card d-inline-flex align-items-center justify-content-center bg-white border rounded-4 shadow-sm mx-1 mx-md-2 p-2">
                                <img src="{{ asset('hopewell/assets/images/brands/' . $brand['img']) }}" alt="{{ $brand['nama'] }}"
                                    title="{{ $brand['nama'] }}"
                                    class="brand-logo-img"
                                    style="object-fit: contain;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                <span class="fw-bolder text-secondary"
                                    style="display: none; font-size: 0.8rem; letter-spacing: 1px;">
                                    {{ strtoupper($brand['nama']) }}
                                </span>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         KATALOG PENYEWAAN (SATUAN & PAKET)
    ============================================ -->
    <section class="section-pad bg-white pt-3 pt-md-5" id="causes">
        <div class="container px-3 px-md-4" style="max-width: 1260px;">

            <!-- HEADER KATALOG -->
            <div class="text-center mx-auto mb-4 mb-md-5" style="max-width:640px;" data-aos="fade-up">
                <span class="eyebrow text-success bg-success-subtle"><i class="bi bi-bag-check-fill"></i> Katalog Sewa</span>
                <h2 class="section-title mt-2 mt-md-3" style="font-size:clamp(1.45rem,3.2vw,2.5rem);">Daftar Peralatan & Paket</h2>
                <p class="section-sub mx-auto mt-1 mt-md-2" style="font-size: 0.85rem;">Pilih alat satuan sesuai kebutuhan, atau ambil Paket Hemat agar lebih praktis dan murah!</p>
            </div>

            <!-- BAGIAN 1: PAKET HEMAT CAMPING -->
            <h4 class="fw-bold mb-3 mb-md-4 text-dark sipen-sec-heading" data-aos="fade-right">
                <i class="bi bi-box2-heart text-dark me-2"></i> Paket Hemat
            </h4>

            <div class="row g-2 g-md-4 mb-4 mb-md-5">
                @foreach ($pakets as $idx => $pkt)
                    @php
                        $daftarItem = $pkt->items->count() > 0
                            ? $pkt->items->map(fn($it) => $it->jumlah . 'x ' . $it->nama_peralatan)->toArray()
                            : array_values(array_filter(array_map('trim', explode(',', $pkt->deskripsi ?? ''))));
                    @endphp
                    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $idx * 100 }}">
                        <div class="cause-card bg-white border rounded-4 shadow-sm h-100 overflow-hidden d-flex flex-column">
                            <div class="p-2 p-md-3 text-center fw-bold text-dark border-bottom text-uppercase sipen-pkt-header"
                                style="background-color: #f8fafc; letter-spacing: 0.4px;">
                                {{ \Illuminate\Support\Str::before($pkt->nama_paket, ' (') }}
                            </div>
                            <div class="cause-body p-2 p-md-4 d-flex flex-column flex-grow-1">
                                <ul class="list-unstyled mb-2 mb-md-4 text-muted sipen-pkt-list">
                                    @foreach ($daftarItem as $baris)
                                        <li class="mb-1 mb-md-2 text-truncate" title="{{ $baris }}">
                                            &bull; {{ $baris }}
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="d-flex justify-content-between align-items-center pt-2 pt-md-3 border-top mt-auto">
                                    <span class="fw-bold text-dark sipen-prod-price mb-0">Rp
                                        {{ number_format($pkt->harga_paket, 0, ',', '.') }}</span>
                                    <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="id" value="paket_{{ $pkt->id }}">
                                        <input type="hidden" name="paket_id" value="{{ $pkt->id }}">
                                        <input type="hidden" name="name" value="{{ $pkt->nama_paket }}">
                                        <input type="hidden" name="price" value="{{ $pkt->harga_paket }}">
                                        <button type="submit"
                                            class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm sipen-add-btn"
                                            title="Tambah ke Keranjang">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- PILIHAN TERBAIK MINGGU INI -->
            <section id="terbaik" class="py-3 py-md-5 bg-white">
                <div class="px-0" data-aos="fade-up">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3 mb-md-4">
                        <div>
                            <h4 class="fw-bold text-dark mb-1 sipen-sec-heading">Pilihan Terbaik Minggu Ini!</h4>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Gear pilihan pendaki, siap temani petualanganmu.</p>
                        </div>
                        <a href="{{ route('katalog.products') }}"
                            class="btn btn-dark rounded-3 px-3 px-md-4 py-2 fw-semibold shadow-sm text-nowrap" style="font-size: 0.78rem;">
                            Semua &rarr;
                        </a>
                    </div>

                    <div class="row row-cols-2 row-cols-md-4 g-2 g-md-4">
                        @foreach ($pilihanTerbaik as $item)
                            @php
                                $fotoItem = $item->foto
                                    ? (str_starts_with($item->foto, 'hopewell/') ? asset($item->foto) : asset('storage/' . $item->foto))
                                    : asset('hopewell/assets/images/tendaki-borneo-4.jpg');
                            @endphp
                            <div class="col">
                                <div class="card h-100 border shadow-sm rounded-3 rounded-md-4 p-2 p-md-3 bg-white">
                                    <div class="rounded-3 mb-1 mb-md-3 d-flex align-items-center justify-content-center sipen-prod-img-box">
                                        <img src="{{ $fotoItem }}" alt="{{ $item->nama_peralatan }}" class="img-fluid sipen-prod-img"
                                            style="object-fit: contain;">
                                    </div>
                                    <div class="card-body p-1 p-md-2 d-flex flex-column text-start">
                                        <h6 class="fw-bold text-dark mb-1 sipen-prod-title text-truncate" title="{{ $item->nama_peralatan }}">
                                            {{ $item->nama_peralatan }}</h6>
                                        <p class="text-muted mb-2 mb-md-3 sipen-prod-desc">{{ $item->deskripsi }}</p>

                                        <div class="d-flex justify-content-between align-items-center pt-1 pt-md-2 border-top mt-auto">
                                            <span class="fw-bold text-dark sipen-prod-price mb-0">Rp
                                                {{ number_format($item->harga_sewa_harian, 0, ',', '.') }}</span>
                                            <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="id" value="alat_{{ $item->id }}">
                                                <input type="hidden" name="peralatan_id" value="{{ $item->id }}">
                                                <input type="hidden" name="name" value="{{ $item->nama_peralatan }}">
                                                <input type="hidden" name="price" value="{{ $item->harga_sewa_harian }}">
                                                <button type="submit"
                                                    class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm sipen-add-btn"
                                                    title="Tambah ke Keranjang">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- TESTIMONI PELANGGAN -->
            <section id="testimoni" class="py-4 py-md-5 bg-white overflow-hidden">
                <div class="container text-center mb-4 mb-md-5" data-aos="fade-up">
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 py-md-2 fw-semibold mb-2"
                        style="font-size: 0.75rem;">
                        Testimoni
                    </span>
                    <h2 class="fw-bold text-dark mb-0" style="font-size: clamp(1.45rem, 3vw, 2rem);">Apa kata mereka?</h2>
                </div>

                @php
                    $testimoniList = [
                        [
                            'judul' => 'Proses cepat dan admin ramah',
                            'isi' => 'Pelayanannya cepat, adminnya ramah dan bisa ngasih solusi peralatan yang pas bagi campers pemula.',
                            'nama' => 'Rizky Pratama',
                            'avatar' => 'https://ui-avatars.com/api/?name=Rizky+Pratama&background=e2e8f0&color=1e293b&bold=true'
                        ],
                        [
                            'judul' => 'Selalu jadi langganan',
                            'isi' => 'Tidak pernah kecewa, langganan selalu di sini karena kondisi barangnya bersih, wangi, dan terawat.',
                            'nama' => 'Aditya Mahendra',
                            'avatar' => 'https://ui-avatars.com/api/?name=Aditya+Mahendra&background=fde68a&color=92400e&bold=true'
                        ],
                        [
                            'judul' => 'Kualitas barang bagus',
                            'isi' => 'Harganya affordable banget di Banjarbaru dan cocok di kantong mahasiswa maupun campers pemula.',
                            'nama' => 'Nadia Putri',
                            'avatar' => 'https://ui-avatars.com/api/?name=Nadia+Putri&background=fecdd3&color=9f1239&bold=true'
                        ],
                        [
                            'judul' => 'Tenda kokoh & anti bocor',
                            'isi' => 'Kemarin camp pas hujan deras di Bukit Manjai, tenda Borneo-nya aman banget dan tidak rembes sama sekali.',
                            'nama' => 'Fajar Ramadhan',
                            'avatar' => 'https://ui-avatars.com/api/?name=Fajar+Ramadhan&background=bae6fd&color=075985&bold=true'
                        ],
                        [
                            'judul' => 'Booking praktis tanpa ribet',
                            'isi' => 'Tinggal pilih tanggal ambil dan durasi di web, barang langsung siap diambil tepat waktu.',
                            'nama' => 'Aulia Rahman',
                            'avatar' => 'https://ui-avatars.com/api/?name=Aulia+Rahman&background=bbf7d0&color=166534&bold=true'
                        ],
                    ];
                @endphp

                <div class="testi-marquee-wrap py-2">
                    <div class="testi-marquee-track">
                        @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                            @foreach ($testimoniList as $testi)
                                <div
                                    class="testi-card bg-white border rounded-4 p-3 p-md-4 mx-2 mx-md-3 d-inline-flex flex-column justify-content-between shadow-sm">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-2" style="font-size: 0.92rem;">{{ $testi['judul'] }}</h6>
                                        <p class="text-muted mb-3 mb-md-4"
                                            style="font-size: 0.8rem; line-height: 1.5; white-space: normal;">
                                            {{ $testi['isi'] }}
                                        </p>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between pt-2">
                                        <div class="d-flex align-items-center gap-2 gap-md-3">
                                            <img src="{{ $testi['avatar'] }}" alt="{{ $testi['nama'] }}"
                                                class="rounded-circle object-fit-cover" style="width: 36px; height: 36px;">
                                            <span class="fw-bold text-dark" style="font-size: 0.84rem;">{{ $testi['nama'] }}</span>
                                        </div>

                                        <div class="d-flex gap-1">
                                            @for ($s = 0; $s < 5; $s++)
                                                <i class="bi bi-star-fill" style="color: #f59e0b; font-size: 0.82rem;"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
            </section>

        </div>
    </section>

    <style>
        /* Hero & Booking Bar Default (Desktop) */
        .sipen-hero-section {
            min-height: 490px;
            padding-top: 50px;
            padding-bottom: 90px;
        }
        .sipen-hero-eyebrow {
            font-size: 0.82rem;
        }
        .sipen-hero-title {
            font-size: clamp(2rem, 3.5vw, 2.75rem);
            line-height: 1.2;
        }
        .sipen-hero-badges {
            font-size: 0.8rem;
        }
        .sipen-booking-wrap {
            margin-top: -48px;
        }
        .sipen-sec-heading {
            font-size: 1.35rem;
        }

        /* Paket Hemat Default (Desktop) */
        .sipen-pkt-header {
            font-size: 0.92rem;
        }
        .sipen-pkt-list {
            font-size: 0.82rem;
        }

        /* Brand Marquee */
        .brand-marquee-wrap {
            width: 100%;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
        }
        .brand-marquee-track {
            display: inline-flex;
            align-items: center;
            animation: brandScroll 22s linear infinite;
        }
        .brand-marquee-track:hover {
            animation-play-state: paused;
        }
        .brand-card {
            width: 210px;
            height: 105px;
            flex-shrink: 0;
            vertical-align: middle;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .brand-logo-img {
            max-width: 175px;
            max-height: 85px;
        }
        .brand-card:hover {
            transform: translateY(-3px);
            border-color: #10b981 !important;
        }
        @keyframes brandScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Kartu Produk */
        .sipen-prod-img-box {
            height: 185px;
        }
        .sipen-prod-img {
            max-height: 170px;
        }
        .sipen-prod-title {
            font-size: 0.92rem;
        }
        .sipen-prod-desc {
            font-size: 0.78rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .sipen-prod-price {
            font-size: 1rem;
        }
        .sipen-add-btn {
            width: 34px;
            height: 34px;
            font-size: 0.85rem;
        }

        /* Testimoni Marquee */
        .testi-marquee-wrap {
            width: 100%;
            overflow: hidden;
            position: relative;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 12%, black 88%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, black 12%, black 88%, transparent 100%);
        }
        .testi-marquee-track {
            display: inline-flex;
            align-items: stretch;
            animation: testiScroll 35s linear infinite;
        }
        .testi-marquee-track:hover {
            animation-play-state: paused;
        }
        .testi-card {
            width: 390px;
            min-height: 215px;
            flex-shrink: 0;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .testi-card:hover {
            transform: translateY(-3px);
            border-color: #cbd5e1 !important;
        }
        @keyframes testiScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ============================================
           KHUSUS LAYAR HP / MOBILE (< 768px)
        ============================================ */
        @media (max-width: 767.98px) {
            .sipen-hero-section {
                min-height: 280px;
                padding-top: 28px;
                padding-bottom: 52px;
            }
            .sipen-hero-eyebrow {
                font-size: 0.74rem;
            }
            .sipen-hero-title {
                font-size: 1.55rem;
                line-height: 1.25;
            }
            .sipen-hero-badges {
                font-size: 0.72rem;
            }
            .sipen-booking-wrap {
                margin-top: -32px;
            }
            .sipen-sec-heading {
                font-size: 1.12rem;
            }
            .sipen-pkt-header {
                font-size: 0.76rem;
            }
            .sipen-pkt-list {
                font-size: 0.7rem;
                line-height: 1.35;
            }
            .brand-card {
                width: 135px;
                height: 68px;
            }
            .brand-logo-img {
                max-width: 105px;
                max-height: 48px;
            }
            .sipen-prod-img-box {
                height: 85px;
            }
            .sipen-prod-img {
                max-height: 78px;
            }
            .sipen-prod-title {
                font-size: 0.78rem;
            }
            .sipen-prod-desc {
                font-size: 0.68rem;
                -webkit-line-clamp: 1;
            }
            .sipen-prod-price {
                font-size: 0.8rem;
            }
            .sipen-add-btn {
                width: 24px;
                height: 24px;
                font-size: 0.7rem;
                padding: 0;
            }
            .testi-card {
                width: 285px;
                min-height: 185px;
            }
            .testi-marquee-wrap {
                -webkit-mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
                mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
            }
        }
    </style>

@endsection