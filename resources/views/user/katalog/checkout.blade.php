@extends('layouts.frontend')

@section('content')
    <style>
        .top-stripe-camp {
            height: 4px;
            width: 100%;
            background-image: repeating-linear-gradient(45deg,
                    #064e3b,
                    #064e3b 24px,
                    transparent 24px,
                    transparent 34px,
                    #10b981 34px,
                    #10b981 58px,
                    transparent 58px,
                    transparent 68px);
        }

        .pay-tab-btn {
            border: 1.5px solid #e2e8f0;
            background-color: #ffffff;
            color: #1e293b;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            position: relative;
            transition: all 0.15s ease;
        }

        .pay-tab-btn:hover {
            border-color: #064e3b;
            color: #064e3b;
        }

        .pay-tab-btn.active {
            border-color: #064e3b;
            color: #064e3b;
            font-weight: 600;
            background-color: #f0fdf4;
        }

        .pay-tab-btn.active::after {
            content: '✓';
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: #064e3b;
            color: #ffffff;
            font-size: 0.62rem;
            line-height: 1;
            padding: 3px 4px 2px 5px;
            border-top-left-radius: 5px;
        }

        .sub-option-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .sub-option-row:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }

        .sub-option-row input[type="radio"] {
            accent-color: #064e3b;
            width: 17px;
            height: 17px;
        }
    </style>

    <div class="py-5" style="background-color: #f5f6f8; min-height: 78vh;">
        <div class="container" style="max-width: 1040px;">
            @php
                $user = Auth::user();
                $cart = session('cart', []);
                $durasi = (int) session('durasi', 2);
                $tglAmbil = session('tgl_ambil', date('Y-m-d'));
                $tglKembali = \Carbon\Carbon::parse($tglAmbil)->addDays($durasi)->locale('id')->translatedFormat('D, d M Y');
                $totalPerHari = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
                $totalQty = collect($cart)->sum('quantity');
                $totalBayar = $totalPerHari * $durasi;

                $gambarKatalog = [
                    'Paket Enjoyy (Tenda 4P + Set)' => 'tendaki-borneo-4.jpg',
                    'Paket Beramian (Tenda 4P + Set)' => 'Tenda Compass 2P.jpg',
                    'Paket Dadakan (Tenda 2P + Set)' => 'Great Outdoor Java 2.jpg',
                    'Paket Gabut (Tenda 2P + Set)' => 'GO Macadamia.jpg',
                    'Tenda Borneo Almond' => 'tendaki-borneo-4.jpg',
                    'Tenda Compass Biru' => 'Tenda Compass 2P.jpg',
                    'Tenda Rei Eibot' => 'tendaki-borneo-4.jpg',
                    'Great Outdoor Java 2' => 'Great Outdoor Java 2.jpg',
                    'GO Macadamia' => 'GO Macadamia.jpg',
                    'Tenda Compass 2P' => 'Tenda Compass 2P.jpg',
                    'Carrier 65L Rei Horizon' => 'Carrier 65L Rei Horizon.jpg',
                    'Carrier 60L Consina' => 'carrier_consina.jpg',
                    'Carrier TNF 45L' => 'Carrier TNF 45L.jpg',
                    'Daypack 25L Consina' => 'Daypack 25L Consina.jpg',
                    'Hydropack' => 'Hydropack.jpg',
                    'Sepatu Gunung SNTA' => 'Sepatu Gunung SNTA.jpg',
                    'Kompor Portable/BBQ' => 'Kompor Portable.jpg',
                    'Kompor Mawar' => 'Kompor Mawar.jpg',
                    'Kompor Kotak' => 'Kompor Kotak.jpg',
                    'Gas Portable Baru' => 'Gas Portable Baru.jpg',
                    'Cooking Set DS-308' => 'Cooking Set DS-308.jpg',
                    'Cooking Set DS-200' => 'Cooking Set DS-200.jpg',
                    'Nesting TNI' => 'Nesting TNI.jpg',
                    'Pan Bulegogi Batu' => 'Pan Bulegogi Batu.jpg',
                    'Pan Idola/Kotak' => 'Pan Idola.jpg',
                    'Kursi Speeds (L)' => 'Kursi Speeds (L).jpg',
                    'Kursi Dhaulagiri' => 'Kursi Dhaulagiri.jpg',
                    'Meja Portable Alumunium' => 'Meja Portable Alumunium.jpg',
                    'Hammock Besar' => 'Hammock Besar.jpg',
                    'Tikar / Alat Piknik' => 'Tikar.jpg',
                    'Sleeping Bag' => 'Sleeping Bag.jpg',
                    'Matras Alas Tidur' => 'Matras Alas Tidur.jpg',
                    'Flysheet 3x4 M' => 'Flysheet 3x4 M.webp',
                    'Treaking Pole' => 'Treaking Pole.jpg',
                    'Tripod Bluetooth' => 'Tripod Bluetooth.jpg',
                    'Lensa Apexel' => 'Lensa Apexel.jpg',
                    'Headlamp/Lampu Tenda' => 'Headlamp.jpg',
                    'Lampu Darat/Bulat' => 'Lampu Darat.jpg',
                ];
            @endphp

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3 mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('checkout.proses') }}" method="POST" enctype="multipart/form-data"
                id="formCheckoutSipencamp">
                @csrf
                <input type="hidden" name="metode_pembayaran" id="inputMetodePembayaran" value="COD">
                <input type="hidden" name="detail_metode" id="inputDetailMetode" value="COD - Bayar di Tempat">

                <!-- 1. KARTU IDENTITAS PENYEWA & JADWAL -->
                <div class="card border-0 shadow-sm rounded-3 bg-white mb-3 overflow-hidden">
                    <div class="top-stripe-camp"></div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2 text-success fw-semibold"
                                style="font-size: 0.98rem;">
                                <i class="bi bi-person-badge-fill"></i>
                                <span>Data Penyewa &amp; Jadwal Pengambilan</span>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                Durasi {{ $durasi }} Hari
                            </span>
                        </div>

                        <!-- Form Biodata Penyewa (Nama, No HP, Alamat) -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-dark mb-1">Nama Lengkap <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_penyewa" class="form-control form-control-sm"
                                    placeholder="Nama lengkap" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-dark mb-1">Nomor WhatsApp <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="no_hp"
                                    value="{{ old('no_hp', $user->no_hp ?? $user->telepon ?? '') }}"
                                    class="form-control form-control-sm" placeholder="Contoh: 081234567890" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-dark mb-1">Alamat Lengkap <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="alamat" value="{{ old('alamat', $user->alamat ?? '') }}"
                                    class="form-control form-control-sm" placeholder="Contoh: Jl. A. Yani Km 33, Banjarbaru"
                                    required>
                            </div>
                        </div>

                        <!-- Info Jadwal & Ketentuan Wajib Foto Identitas -->
                        <div class="p-3 rounded-3 bg-light border d-flex flex-column gap-2 small">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="text-muted">Lokasi Pengambilan:</span>
                                    <strong class="text-dark">Basecamp SipenCamp Banjarbaru</strong> (Area Kampus STMIK
                                    Banjarbaru)
                                </div>
                                <div>
                                    <span class="text-muted">Jadwal Sewa:</span>
                                    <strong
                                        class="text-dark">{{ \Carbon\Carbon::parse($tglAmbil)->locale('id')->translatedFormat('d M Y') }}</strong>
                                    &nbsp;s/d&nbsp;
                                    <strong class="text-dark">{{ $tglKembali }}</strong>
                                </div>
                            </div>

                            <div class="pt-2 border-top d-flex align-items-start gap-2 text-dark">
                                <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="cekIdentitas"
                                    name="setuju_identitas" required style="accent-color: #064e3b;">
                                <label class="form-check-label" for="cekIdentitas" style="font-size: 0.8rem;">
                                    <strong>Syarat Pengambilan Alat:</strong> Saya bersedia difoto bersama kartu identitas
                                    asli (<strong>KTP / KTM / SIM</strong>) oleh petugas saat pengambilan peralatan di
                                    basecamp sebagai jaminan penyewaan.
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. KARTU PRODUK DISEWA & PESAN CATATAN -->
                <div class="card border-0 shadow-sm rounded-3 bg-white mb-3 overflow-hidden">
                    <!-- Header Kolom -->
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <span class="fw-bold text-dark" style="font-size: 1rem;">Peralatan Disewa</span>
                            </div>
                            <div class="col-md-2 text-center text-muted small d-none d-md-block">Harga / Hari</div>
                            <div class="col-md-2 text-center text-muted small d-none d-md-block">Jumlah</div>
                            <div class="col-md-2 text-end text-muted small d-none d-md-block">Subtotal / Hari</div>
                        </div>
                    </div>

                    <!-- Daftar Item -->
                    <div class="card-body p-0">
                        @foreach($cart as $details)
                            @php
                                $subtotalItem = $details['price'] * $details['quantity'];
                                $imgFile = $details['image'] ?? ($gambarKatalog[$details['name']] ?? 'tendaki-borneo-4.jpg');
                            @endphp
                            <div class="px-4 py-3 border-bottom">
                                <div class="row align-items-center g-3">
                                    <div class="col-12 col-md-6 d-flex align-items-center gap-3">
                                        <div class="border rounded-2 p-1 bg-white d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 54px; height: 54px;">
                                            <img src="{{ asset('hopewell/assets/images/' . $imgFile) }}"
                                                alt="{{ $details['name'] }}" class="img-fluid"
                                                style="max-height: 44px; object-fit: contain;">
                                        </div>
                                        <div class="fw-medium text-dark" style="font-size: 0.9rem;">{{ $details['name'] }}</div>
                                    </div>

                                    <div class="col-4 col-md-2 text-start text-md-center small text-dark">
                                        Rp {{ number_format($details['price'], 0, ',', '.') }}
                                    </div>

                                    <div class="col-4 col-md-2 text-center small text-dark">
                                        {{ $details['quantity'] }}
                                    </div>

                                    <div class="col-4 col-md-2 text-end fw-semibold text-dark small">
                                        Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Baris Pesan / Catatan & Total Pesanan -->
                    <div class="bg-light px-4 py-3">
                        <div class="row align-items-center g-3">
                            <div class="col-md-6 d-flex align-items-center gap-3">
                                <label class="text-muted small mb-0 text-nowrap">Pesan:</label>
                                <input type="text" name="catatan" class="form-control form-control-sm bg-white"
                                    placeholder="(Opsional) Tinggalkan pesan untuk admin, misal jam ambil...">
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span class="text-muted small me-2">Total Pesanan ({{ $totalQty }} Unit &times;
                                    {{ $durasi }} Hari):</span>
                                <span class="fw-bold text-success fs-5">Rp
                                    {{ number_format($totalBayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. KARTU METODE PEMBAYARAN (COD, QRIS, E-WALLET, TRANSFER BANK) & RINGKASAN -->
                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <!-- Baris Pilihan Tab Metode Pembayaran -->
                    <div class="p-4 border-bottom">
                        <div class="row align-items-center g-3">
                            <div class="col-md-3">
                                <h6 class="fw-bold text-dark mb-0">Metode Pembayaran</h6>
                            </div>
                            <div class="col-md-9">
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="pay-tab-btn active" onclick="pilihMetode('COD', this)">
                                        COD
                                    </button>
                                    <button type="button" class="pay-tab-btn" onclick="pilihMetode('QRIS', this)">
                                        QRIS
                                    </button>
                                    <button type="button" class="pay-tab-btn" onclick="pilihMetode('E-Wallet', this)">
                                        E-Wallet
                                    </button>
                                    <button type="button" class="pay-tab-btn" onclick="pilihMetode('Transfer Bank', this)">
                                        Transfer Bank
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Dinamis Berdasarkan Metode yang Dipilih -->
                        <div class="row mt-4 pt-3 border-top">
                            <div class="col-md-3">
                                <span class="text-muted small fw-semibold" id="labelSubPilihan">Keterangan COD</span>
                            </div>
                            <div class="col-md-9">
                                <!-- 1. PANEL COD -->
                                <div id="panel-COD" class="panel-metode">
                                    <div class="p-3 rounded-3 border bg-light small text-dark">
                                        <div class="fw-semibold mb-1"><i class="bi bi-cash-coin text-success me-1"></i>
                                            Bayar Tunai di Tempat (COD)</div>
                                        <div class="text-muted">Pembayaran dilakukan secara tunai saat pengambilan peralatan
                                            di Basecamp SipenCamp Banjarbaru dengan menunjukkan kartu identitas (KTP/KTM).
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. PANEL QRIS -->
                                <div id="panel-QRIS" class="panel-metode d-none">
                                    <div class="p-3 rounded-3 border bg-light small text-dark">
                                        <div class="fw-semibold mb-1"><i class="bi bi-qr-code-scan text-success me-1"></i>
                                            Pembayaran Instan via QRIS</div>
                                        <div class="text-muted">Kode QRIS akan ditampilkan setelah Anda menekan tombol
                                            <strong>Buat Pesanan</strong>. Mendukung seluruh aplikasi m-Banking &amp;
                                            E-Wallet.
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. PANEL E-WALLET -->
                                <div id="panel-E-Wallet" class="panel-metode d-none">
                                    <div class="d-flex flex-column gap-2" style="max-width: 440px;">
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_ewallet" value="DANA" checked
                                                onchange="setDetail('DANA')">
                                            <span class="badge bg-primary px-2 py-1">DANA</span>
                                            <span class="fw-medium text-dark small">DANA (0812-3456-7890)</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_ewallet" value="GoPay"
                                                onchange="setDetail('GoPay')">
                                            <span class="badge bg-info text-dark px-2 py-1">GoPay</span>
                                            <span class="fw-medium text-dark small">GoPay (0812-3456-7890)</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_ewallet" value="OVO" onchange="setDetail('OVO')">
                                            <span class="badge px-2 py-1 text-white"
                                                style="background-color: #4c1d95;">OVO</span>
                                            <span class="fw-medium text-dark small">OVO (0812-3456-7890)</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_ewallet" value="ShopeePay"
                                                onchange="setDetail('ShopeePay')">
                                            <span class="badge px-2 py-1 text-white"
                                                style="background-color: #ea580c;">ShopeePay</span>
                                            <span class="fw-medium text-dark small">ShopeePay (0812-3456-7890)</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- 4. PANEL TRANSFER BANK -->
                                <div id="panel-Transfer Bank" class="panel-metode d-none">
                                    <div class="d-flex flex-column gap-2" style="max-width: 440px;">
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_bank" value="SeaBank" checked
                                                onchange="setDetail('SeaBank')">
                                            <span class="badge px-2 py-1 text-white"
                                                style="background-color: #f97316;">SeaBank</span>
                                            <span class="fw-medium text-dark small">SeaBank &bull; 901394708369</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_bank" value="Bank BRI"
                                                onchange="setDetail('Bank BRI')">
                                            <span class="badge bg-primary px-2 py-1">BRI</span>
                                            <span class="fw-medium text-dark small">Bank BRI &bull;
                                                0012-01-045678-50-3</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_bank" value="Bank Mandiri"
                                                onchange="setDetail('Bank Mandiri')">
                                            <span class="badge bg-warning text-dark px-2 py-1">Mandiri</span>
                                            <span class="fw-medium text-dark small">Bank Mandiri &bull;
                                                031-00-1456789-0</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_bank" value="Bank BNI"
                                                onchange="setDetail('Bank BNI')">
                                            <span class="badge px-2 py-1 text-white"
                                                style="background-color: #0d9488;">BNI</span>
                                            <span class="fw-medium text-dark small">Bank BNI &bull; 0845678912</span>
                                        </label>
                                        <label class="sub-option-row">
                                            <input type="radio" name="sub_bank" value="Bank BCA"
                                                onchange="setDetail('Bank BCA')">
                                            <span class="badge px-2 py-1 text-white"
                                                style="background-color: #1d4ed8;">BCA</span>
                                            <span class="fw-medium text-dark small">Bank BCA &bull; 8275123456</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- BOX UPLOAD BUKTI BAYAR (OPSIONAL UNTUK QRIS / E-WALLET / TRANSFER BANK) -->
                                <div id="boxUploadBukti" class="mt-3 p-3 rounded-3 border bg-white d-none"
                                    style="max-width: 440px;">
                                    <label class="form-label small fw-semibold text-dark mb-1">
                                        <i class="bi bi-receipt text-success me-1"></i> Bukti Pembayaran
                                        (Opsional)
                                    </label>
                                    <input type="file" name="bukti_bayar" class="form-control form-control-sm"
                                        accept="image/png, image/jpeg">
                                    <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                        Bisa langsung diunggah sekarang (JPG/PNG) atau ditunjukkan langsung ke
                                        admin saat pengambilan alat di toko.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Kalkulasi Biaya (Kanan Bawah Ala Shopee) -->
                <div class="p-4 border-bottom" style="background-color: #fcfdfd;">
                    <div class="row justify-content-end">
                        <div class="col-md-5 col-lg-4">
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Subtotal Tarif Harian</span>
                                <span class="text-dark">Rp {{ number_format($totalPerHari, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Durasi Penyewaan</span>
                                <span class="text-dark">{{ $durasi }} Hari</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted">Biaya Layanan</span>
                                <span class="text-dark">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="text-muted small">Total Pembayaran</span>
                                <span class="fw-bold text-success fs-3">Rp
                                    {{ number_format($totalBayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Baris Tombol Aksi Buat Pesanan -->
                <div class="px-4 py-3 bg-white d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="small text-muted">
                        <a href="{{ route('cart.index') }}" class="text-decoration-none text-secondary me-3">&larr;
                            Kembali ke Keranjang</a>
                        <span class="d-none d-sm-inline">Dengan klik <strong>"Buat Pesanan"</strong>, Anda menyetujui
                            Syarat &amp; Ketentuan SipenCamp.</span>
                    </div>

                    <button type="submit" class="btn text-white fw-bold px-5 py-2.5 rounded-2 shadow-sm"
                        style="background-color: #064e3b; min-width: 210px;">
                        Buat Pesanan
                    </button>
                </div>
        </div>
        </form>
    </div>
    
    <!-- OVERLAY LOADING SAAT BUAT PESANAN -->
    <div id="loadingCheckoutOverlay"
        class="position-fixed top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center"
        style="background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(4px); z-index: 9999;">
        <div class="text-center p-4">
            <div class="spinner-border text-success mb-3" role="status"
                style="width: 3.2rem; height: 3.2rem; border-width: 4px;"></div>
            <h5 class="fw-bold text-dark mb-1">Memproses Pesanan Anda...</h5>
            <p class="text-muted small mb-0">Menyimpan rincian penyewaan dan meneruskan ke petugas basecamp</p>
        </div>
    </div>

    <script>
        function pilihMetode(metode, btnElement) {
            // Reset active tab
            document.querySelectorAll('.pay-tab-btn').forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            // Sembunyikan semua panel metode
            document.querySelectorAll('.panel-metode').forEach(panel => panel.classList.add('d-none'));

            // Tampilkan panel terpilih
            const targetPanel = document.getElementById('panel-' + metode);
            if (targetPanel) {
                targetPanel.classList.remove('d-none');
            }

            // Update input hidden, label, dan kotak upload bukti
            document.getElementById('inputMetodePembayaran').value = metode;
            const labelSub = document.getElementById('labelSubPilihan');
            const boxBukti = document.getElementById('boxUploadBukti');

            if (metode === 'COD') {
                labelSub.innerText = 'Keterangan COD';
                document.getElementById('inputDetailMetode').value = 'COD - Bayar di Tempat';
                boxBukti.classList.add('d-none');
            } else {
                boxBukti.classList.remove('d-none');

                if (metode === 'QRIS') {
                    labelSub.innerText = 'Keterangan QRIS';
                    document.getElementById('inputDetailMetode').value = 'QRIS SipenCamp';
                } else if (metode === 'E-Wallet') {
                    labelSub.innerText = 'Pilih E-Wallet';
                    const checkedEw = document.querySelector('input[name="sub_ewallet"]:checked');
                    document.getElementById('inputDetailMetode').value = checkedEw ? checkedEw.value : 'DANA';
                } else if (metode === 'Transfer Bank') {
                    labelSub.innerText = 'Pilih Bank';
                    const checkedBank = document.querySelector('input[name="sub_bank"]:checked');
                    document.getElementById('inputDetailMetode').value = checkedBank ? checkedBank.value : 'SeaBank';
                }
            }
        }

        function setDetail(namaChannel) {
            document.getElementById('inputDetailMetode').value = namaChannel;
        }

        document.getElementById('formCheckoutSipencamp').addEventListener('submit', function () {
        const overlay = document.getElementById('loadingCheckoutOverlay');
        overlay.classList.remove('d-none');
        overlay.classList.add('d-flex');
    });
    </script>

@endsection