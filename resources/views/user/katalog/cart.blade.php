@extends('layouts.frontend')

@section('content')
<div class="py-5" style="background-color: #f5f6f8; min-height: 75vh;">
    <div class="container" style="max-width: 1080px;">
        @php
            $hasItems   = session('cart') && count(session('cart')) > 0;
            $durasi     = (int) session('durasi', 2);
            $tglAmbil   = session('tgl_ambil', date('Y-m-d'));
            $tglKembaliFormatted = \Carbon\Carbon::parse($tglAmbil)->addDays($durasi)->locale('id')->translatedFormat('D, d M Y');

            // Pemetaan gambar produk berdasarkan nama alat/paket
            $gambarKatalog = [
                'Paket Enjoyy (Tenda 4P + Set)'   => 'tendaki-borneo-4.jpg',
                'Paket Beramian (Tenda 4P + Set)' => 'Tenda Compass 2P.jpg',
                'Paket Dadakan (Tenda 2P + Set)'  => 'Great Outdoor Java 2.jpg',
                'Paket Gabut (Tenda 2P + Set)'    => 'GO Macadamia.jpg',
                'Tenda Borneo Almond'             => 'tendaki-borneo-4.jpg',
                'Tenda Compass Biru'              => 'Tenda Compass 2P.jpg',
                'Tenda Rei Eibot'                 => 'tendaki-borneo-4.jpg',
                'Great Outdoor Java 2'            => 'Great Outdoor Java 2.jpg',
                'GO Macadamia'                    => 'GO Macadamia.jpg',
                'Tenda Compass 2P'                => 'Tenda Compass 2P.jpg',
                'Carrier 65L Rei Horizon'         => 'Carrier 65L Rei Horizon.jpg',
                'Carrier 60L Consina'             => 'carrier_consina.jpg',
                'Carrier TNF 45L'                 => 'Carrier TNF 45L.jpg',
                'Daypack 25L Consina'             => 'Daypack 25L Consina.jpg',
                'Hydropack'                       => 'Hydropack.jpg',
                'Sepatu Gunung SNTA'              => 'Sepatu Gunung SNTA.jpg',
                'Kompor Portable/BBQ'             => 'Kompor Portable.jpg',
                'Kompor Mawar'                    => 'Kompor Mawar.jpg',
                'Kompor Kotak'                    => 'Kompor Kotak.jpg',
                'Gas Portable Baru'               => 'Gas Portable Baru.jpg',
                'Cooking Set DS-308'              => 'Cooking Set DS-308.jpg',
                'Cooking Set DS-200'              => 'Cooking Set DS-200.jpg',
                'Nesting TNI'                     => 'Nesting TNI.jpg',
                'Pan Bulegogi Batu'               => 'Pan Bulegogi Batu.jpg',
                'Pan Idola/Kotak'                 => 'Pan Idola.jpg',
                'Kursi Speeds (L)'                => 'Kursi Speeds (L).jpg',
                'Kursi Dhaulagiri'                => 'Kursi Dhaulagiri.jpg',
                'Meja Portable Alumunium'         => 'Meja Portable Alumunium.jpg',
                'Hammock Besar'                   => 'Hammock Besar.jpg',
                'Tikar / Alat Piknik'             => 'Tikar.jpg',
                'Sleeping Bag'                    => 'Sleeping Bag.jpg',
                'Matras Alas Tidur'               => 'Matras Alas Tidur.jpg',
                'Flysheet 3x4 M'                  => 'Flysheet 3x4 M.webp',
                'Treaking Pole'                   => 'Treaking Pole.jpg',
                'Tripod Bluetooth'                => 'Tripod Bluetooth.jpg',
                'Lensa Apexel'                    => 'Lensa Apexel.jpg',
                'Headlamp/Lampu Tenda'            => 'Headlamp.jpg',
                'Lampu Darat/Bulat'               => 'Lampu Darat.jpg',
            ];
        @endphp

        @if($hasItems)
            <!-- 1. HEADER HALAMAN & JADWAL SEWA -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-body px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: #ecfdf5; color: #065f46;">
                            <i class="bi bi-bag-check fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Keranjang Sewa</h5>
                            <span class="text-muted" style="font-size: 0.8rem;">Atur jumlah peralatan dan periksa jadwal penyewaan</span>
                        </div>
                    </div>

                    <!-- Info Jadwal Sewa Ringkas -->
                    <div class="d-flex flex-wrap align-items-center gap-3 bg-light border rounded-3 px-3 py-2" style="font-size: 0.82rem;">
                        <div>
                            <span class="text-muted">Tgl Ambil:</span>
                            <strong class="text-dark ms-1">{{ \Carbon\Carbon::parse($tglAmbil)->locale('id')->translatedFormat('d M Y') }}</strong>
                        </div>
                        <span class="text-muted d-none d-sm-inline">|</span>
                        <div>
                            <span class="text-muted">Maks. Kembali:</span>
                            <strong class="text-dark ms-1">{{ $tglKembaliFormatted }}</strong>
                        </div>
                        <span class="text-muted d-none d-sm-inline">|</span>
                        <div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                Durasi: {{ $durasi }} Hari
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. HEADER KOLOM (DESKTOP, TANPA CENTANG) -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3 d-none d-md-block">
                <div class="card-body py-3 px-4 text-muted fw-semibold" style="font-size: 0.83rem;">
                    <div class="row align-items-center">
                        <div class="col-md-5">Peralatan / Paket</div>
                        <div class="col-md-2 text-center">Harga / Hari</div>
                        <div class="col-md-2 text-center">Kuantitas</div>
                        <div class="col-md-2 text-end">Subtotal / Hari</div>
                        <div class="col-md-1 text-center">Aksi</div>
                    </div>
                </div>
            </div>

            <!-- 3. KARTU DAFTAR ITEM SEWA -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4 overflow-hidden">
                <!-- Baris Peralatan -->
                <div>
                    @php 
                        $totalPerHari = 0; 
                        $totalQty     = 0;
                    @endphp
                    @foreach(session('cart') as $id => $details)
                        @php 
                            $subtotalItem = $details['price'] * $details['quantity'];
                            $totalPerHari += $subtotalItem;
                            $totalQty     += $details['quantity'];
                            $imgFile      = $details['image'] ?? ($gambarKatalog[$details['name']] ?? 'tendaki-borneo-4.jpg');
                        @endphp
                        <div class="p-3 px-md-4 border-bottom">
                            <div class="row align-items-center g-3">
                                <!-- Gambar Produk + Nama Peralatan -->
                                <div class="col-12 col-md-5 d-flex align-items-center gap-3">
                                    <div class="rounded-3 border bg-white p-1 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                                        <img src="{{ asset('hopewell/assets/images/' . $imgFile) }}" alt="{{ $details['name'] }}" class="img-fluid" style="max-height: 50px; object-fit: contain;">
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 0.92rem; line-height: 1.3;">{{ $details['name'] }}</div>
                                    </div>
                                </div>

                                <!-- Harga Satuan / Hari -->
                                <div class="col-4 col-md-2 text-start text-md-center">
                                    <span class="d-md-none text-muted d-block" style="font-size: 0.72rem;">Harga/Hari</span>
                                    <span class="text-dark" style="font-size: 0.88rem;">Rp {{ number_format($details['price'], 0, ',', '.') }}</span>
                                </div>

                                <!-- Kuantitas (- 1 +) -->
                                <div class="col-5 col-md-2 text-center">
                                    <div class="d-inline-flex align-items-center border rounded-2 overflow-hidden bg-white">
                                        <form action="{{ route('cart.update') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <input type="hidden" name="quantity" value="{{ $details['quantity'] - 1 }}">
                                            <button type="submit" class="btn btn-sm btn-light border-0 rounded-0 px-2 py-1 text-dark fw-bold">&minus;</button>
                                        </form>

                                        <span class="px-3 fw-semibold text-dark border-start border-end" style="font-size: 0.85rem;">{{ $details['quantity'] }}</span>

                                        <form action="{{ route('cart.update') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <input type="hidden" name="quantity" value="{{ $details['quantity'] + 1 }}">
                                            <button type="submit" class="btn btn-sm btn-light border-0 rounded-0 px-2 py-1 text-dark fw-bold">+</button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Subtotal / Hari (Warna Hitam) -->
                                <div class="col-3 col-md-2 text-end">
                                    <span class="d-md-none text-muted d-block" style="font-size: 0.72rem;">Subtotal</span>
                                    <span class="fw-bold text-dark" style="font-size: 0.92rem;">Rp {{ number_format($subtotalItem, 0, ',', '.') }}</span>
                                </div>

                                <!-- Hapus -->
                                <div class="col-12 col-md-1 text-end text-md-center">
                                    <form action="{{ route('cart.remove') }}" method="POST" class="d-inline form-hapus-item">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="button" class="btn btn-link text-danger text-decoration-none p-0 btn-hapus-swal" data-nama="{{ $details['name'] }}" style="font-size: 0.82rem;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Bar Catatan / Info Tambahan di Bawah Item -->
                <div class="bg-light px-4 py-2 d-flex flex-wrap justify-content-between align-items-center gap-2" style="font-size: 0.8rem;">
                    <span class="text-muted"><i class="bi bi-shield-check text-success me-1"></i>Cek kelengkapannya sebelum melanjutkan pemesanan.</span>
                    <span class="text-dark fw-medium">Subtotal Harian: <strong>Rp {{ number_format($totalPerHari, 0, ',', '.') }}</strong> &times; {{ $durasi }} Hari</span>
                </div>
            </div>

            <!-- 4. STICKY BOTTOM BAR (RINGKASAN & CHECKOUT) -->
            <div class="card border-0 shadow rounded-3 bg-white sticky-bottom" style="bottom: 16px; z-index: 10;">
                <div class="card-body px-4 py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <!-- Kiri: Tombol Tambah Alat -->
                        <div class="d-flex align-items-center gap-3">
                            <a href="{{ route('katalog.products') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-2 fw-medium">
                                &larr; Tambah Alat Lain
                            </a>
                        </div>

                        <!-- Kanan: Total Biaya Sewa + Tombol Checkout -->
                        <div class="d-flex flex-wrap align-items-center gap-3 ms-auto">
                            <div class="text-end">
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    Total Biaya
                                </div>
                                <div class="fw-bold text-success fs-4 lh-1 mt-1">
                                    Rp {{ number_format($totalPerHari * $durasi, 0, ',', '.') }}
                                </div>
                            </div>

                            <a href="{{ route('checkout') }}" class="btn px-4 py-2.5 fw-bold text-white rounded-2 shadow-sm" style="background-color: #064e3b; min-width: 170px;">
                                Checkout ({{ $totalQty }})
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- TAMPILAN JIKA KERANJANG KOSONG -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mx-auto" style="max-width: 500px;">
                <div class="card-body text-center py-5 px-4">
                    <i class="bi bi-cart-x text-muted" style="font-size: 4.5rem; opacity: 0.35;"></i>
                    <h4 class="mt-3 fw-bold text-dark">Keranjang Sewa Kosong</h4>
                    <p class="text-muted small mb-4">Belum ada peralatan camping yang dipilih.<br>Yuk pilih tenda atau paket camping favoritmu sekarang!</p>
                    <a href="{{ route('katalog.products') }}" class="btn text-white px-4 py-2 fw-semibold rounded-2" style="background-color: #064e3b;">
                        Belanja / Sewa Sekarang
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif

        document.querySelectorAll('.btn-hapus-swal').forEach(btn => {
            btn.addEventListener('click', function () {
                const form = this.closest('.form-hapus-item');
                const namaAlat = this.getAttribute('data-nama');

                Swal.fire({
                    title: 'Hapus peralatan?',
                    text: `Keluarkan "${namaAlat}" dari keranjang sewa?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection