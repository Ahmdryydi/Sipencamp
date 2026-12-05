@extends('layouts.frontend')

@section('content')
    <style>
        @keyframes pulseRadar {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 18px rgba(16, 185, 129, 0);
            }

            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .radar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background-color: #ecfdf5;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulseRadar 1.8s infinite;
        }

        .ready-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background-color: #064e3b;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(6, 78, 59, 0.25);
        }

        .step-line {
            height: 3px;
            flex: 1;
            background-color: #e2e8f0;
            transition: background-color 0.3s ease;
        }

        .step-line.active {
            background-color: #10b981;
        }

        .star-btn {
            font-size: 1.85rem;
            color: #cbd5e1;
            cursor: pointer;
            transition: transform 0.15s ease, color 0.15s ease;
        }

        .star-btn.active,
        .star-btn:hover {
            color: #f59e0b;
            transform: scale(1.12);
        }
    </style>

    @php
        $statusSaatIni = $penyewaan->status; // pending, diproses, siap_diambil, disewa, selesai
        $isSiap = in_array($statusSaatIni, ['siap_diambil', 'disewa', 'selesai']);
        $sudahRating = session("rated_{$penyewaan->kode_penyewaan}") || str_contains($penyewaan->catatan ?? '', '[Rating Layanan:');
    @endphp

    <div class="py-5" style="background-color: #f5f6f8; min-height: 80vh;">
        <div class="container" style="max-width: 960px;">

            <!-- 1. KARTU STATUS LIVE ALA GOJEK -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
                <div class="px-4 py-3 text-white d-flex flex-wrap justify-content-between align-items-center gap-2"
                    style="background-color: #064e3b;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-white text-dark fw-bold px-2 py-1">{{ $penyewaan->kode_penyewaan }}</span>
                        <span class="small opacity-75">Status Pesanan</span>
                    </div>
                    <span class="small" id="liveBadgeText">
                        <i class="bi bi-arrow-repeat me-1"></i> Pembaruan Otomatis Aktif
                    </span>
                </div>

                <div class="card-body p-4 p-md-5 text-center">
                    <!-- Ikon Dinamis (Loading Radar vs Centang Siap Diambil) -->
                    <div class="d-flex justify-content-center mb-3">
                        <div id="statusIconWrapper" class="{{ $isSiap ? 'ready-circle' : 'radar-circle' }}">
                            @if($isSiap)
                                <i class="bi bi-check-lg fs-1"></i>
                            @else
                                <div class="spinner-border text-success" role="status" style="width: 2rem; height: 2rem;"></div>
                            @endif
                        </div>
                    </div>

                    <!-- Judul & Deskripsi Dinamis -->
                    <h4 class="fw-bold text-dark mb-1" id="statusHeading">
                        @if($isSiap)
                            Peralatan Siap Diambil!
                        @else
                            Petugas Sedang Menyiapkan Peralatan
                        @endif
                    </h4>
                    <p class="text-muted small mx-auto mb-4" id="statusSubheading" style="max-width: 520px;">
                        @if($isSiap)
                            Semua peralatan Anda telah selesai dicek kelengkapannya. Silakan menuju Basecamp SipenCamp dengan
                            membawa kartu identitas asli (KTP/KTM).
                        @else
                            Mohon tunggu sebentar, petugas basecamp sedang mengecek kondisi dan kelengkapan tenda/peralatan yang
                            Anda pesan.
                        @endif
                    </p>

                    <!-- Stepper Progress 3 Tahap -->
                    <div class="d-flex align-items-center justify-content-between mx-auto px-2" style="max-width: 620px;">
                        <!-- Step 1 -->
                        <div class="text-center" style="width: 110px;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold text-white mb-1"
                                style="width: 34px; height: 34px; background-color: #10b981;">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size: 0.75rem;">Pesanan Masuk</div>
                        </div>

                        <div class="step-line active"></div>

                        <!-- Step 2 -->
                        <div class="text-center" style="width: 120px;">
                            <div id="step2Circle"
                                class="rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold mb-1 {{ $isSiap ? 'text-white' : 'bg-warning-subtle text-warning border border-warning' }}"
                                style="width: 34px; height: 34px; {{ $isSiap ? 'background-color: #10b981;' : '' }}">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size: 0.75rem;">Disiapkan Petugas</div>
                        </div>

                        <div id="lineStep3" class="step-line {{ $isSiap ? 'active' : '' }}"></div>

                        <!-- Step 3 -->
                        <div class="text-center" style="width: 110px;">
                            <div id="step3Circle"
                                class="rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold mb-1 {{ $isSiap ? 'text-white' : 'bg-light text-muted border' }}"
                                style="width: 34px; height: 34px; {{ $isSiap ? 'background-color: #064e3b;' : '' }}">
                                <i class="bi bi-bag-check-fill"></i>
                            </div>
                            <div id="step3Label" class="fw-semibold {{ $isSiap ? 'text-success' : 'text-muted' }}"
                                style="font-size: 0.75rem;">Siap Diambil</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. FORM RATING LAYANAN SISTEM (MUNCUL SAAT PERALATAN SIAP DIAMBIL) -->
            <div id="cardRatingLayanan"
                class="card border-0 shadow-sm rounded-4 bg-white mb-4 {{ $isSiap ? '' : 'd-none' }}">
                <div class="card-body p-4">
                    @if($sudahRating)
                        <div class="text-center py-2">
                            <div class="text-warning fs-4 mb-1">★★★★★</div>
                            <h6 class="fw-bold text-dark mb-1">Terima Kasih Atas Penilaian Anda!</h6>
                            <p class="text-muted small mb-0">Masukan Anda membantu kami meningkatkan kualitas layanan penyewaan
                                SipenCamp.</p>
                        </div>
                    @else
                        <div class="row align-items-center g-3">
                            <div class="col-md-5">
                                <span class="badge bg-success-subtle text-success mb-2">Penilaian Layanan</span>
                                <h6 class="fw-bold text-dark mb-1">Bagaimana pengalaman pemesanan Anda?</h6>
                                <p class="text-muted small mb-0">Beri rating kecepatan penyiapan alat dan kemudahan sistem
                                    SipenCamp.</p>
                            </div>
                            <div class="col-md-7">
                                <form action="{{ route('pesanan.rating', $penyewaan->kode_penyewaan) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="rating" id="inputRatingValue" value="5">
                                    <div class="d-flex align-items-center gap-2 mb-2" id="starContainer">
                                        <i class="bi bi-star-fill star-btn active" data-val="1"></i>
                                        <i class="bi bi-star-fill star-btn active" data-val="2"></i>
                                        <i class="bi bi-star-fill star-btn active" data-val="3"></i>
                                        <i class="bi bi-star-fill star-btn active" data-val="4"></i>
                                        <i class="bi bi-star-fill star-btn active" data-val="5"></i>
                                        <span class="small fw-semibold text-dark ms-2" id="ratingLabelText">Sangat Puas
                                            (5/5)</span>
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="komentar" class="form-control"
                                            placeholder="Tulis ulasan singkat layanan sistem & petugas (opsional)...">
                                        <button type="submit" class="btn text-white fw-semibold px-3"
                                            style="background-color: #064e3b;">
                                            Kirim Rating
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 3. RINCIAN PESANAN & PEMBAYARAN -->
            <div class="row g-4 mb-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-white py-3 px-4 border-bottom">
                            <h6 class="fw-bold text-dark mb-0">Rincian Peralatan Disewa</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle small mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Alat / Paket</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($penyewaan->details as $item)
                                            <tr>
                                                <td class="py-2 fw-medium text-dark">
                                                    {{ $item->nama_item ?? $item->peralatan->nama_peralatan ?? $item->paket->nama_paket ?? 'Peralatan Camping' }}
                                                </td>
                                                <td class="text-center">{{ $item->jumlah }}</td>
                                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-top">
                                            <td colspan="2" class="pt-3 fw-bold text-dark">Total Biaya Sewa</td>
                                            <td class="pt-3 text-end fw-bold text-success fs-6">
                                                Rp {{ number_format($penyewaan->total_biaya, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-white py-3 px-4 border-bottom">
                            <h6 class="fw-bold text-dark mb-0">Info Pengambilan &amp; Pembayaran</h6>
                        </div>
                        <div class="card-body p-4 small">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Penyewa</span>
                                <strong
                                    class="text-dark">{{ $penyewaan->user->nama ?? $penyewaan->user->name ?? $penyewaan->user->username }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Jadwal Ambil</span>
                                <strong
                                    class="text-dark">{{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->locale('id')->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Maks. Kembali</span>
                                <strong
                                    class="text-dark">{{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali_rencana)->locale('id')->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Metode Bayar</span>
                                <strong class="text-dark">{{ $pembayaran->metode_pembayaran ?? 'COD' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between pt-2">
                                <span class="text-muted">Kode Pembayaran</span>
                                <strong class="text-dark">{{ $pembayaran->kode_pembayaran ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. GOOGLE MAPS LOKASI BASECAMP SIPENCAMP -->
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
                <div
                    class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Lokasi
                            Pengambilan Peralatan</h6>
                        <small class="text-muted">Basecamp SipenCamp Banjarbaru (Area Kampus STMIK Banjarbaru, Kalimantan
                            Selatan)</small>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=STMIK+Banjarbaru" target="_blank"
                        class="btn btn-outline-success btn-sm fw-semibold">
                        <i class="bi bi-map me-1"></i> Buka Rute di Google Maps
                    </a>
                </div>
                <div class="card-body p-0">
                    <iframe src="https://maps.google.com/maps?q=STMIK%20Banjarbaru&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%" height="310" style="border:0; display: block;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 small">
                    &larr; Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Interaksi Bintang Rating
            const stars = document.querySelectorAll('.star-btn');
            const ratingInput = document.getElementById('inputRatingValue');
            const ratingText = document.getElementById('ratingLabelText');
            const labelMap = {
                1: 'Kurang (1/5)',
                2: 'Cukup (2/5)',
                3: 'Baik (3/5)',
                4: 'Puas (4/5)',
                5: 'Sangat Puas (5/5)'
            };

            stars.forEach(star => {
                star.addEventListener('click', function () {
                    const val = parseInt(this.getAttribute('data-val'));
                    ratingInput.value = val;
                    ratingText.innerText = labelMap[val];
                    stars.forEach(s => {
                        s.classList.toggle('active', parseInt(s.getAttribute('data-val')) <= val);
                    });
                });
            });

            // Auto-Polling Status Pesanan Tiap 5 Detik (Ala Gojek)
            const statusUrl = "{{ route('pesanan.status', $penyewaan->kode_penyewaan) }}";
            let sudahSiap = {{ $isSiap ? 'true' : 'false' }};

            if (!sudahSiap) {
                const intervalCek = setInterval(() => {
                    fetch(statusUrl)
                        .then(res => res.json())
                        .then(data => {
                            if (['siap_diambil', 'disewa', 'selesai'].includes(data.status)) {
                                sudahSiap = true;
                                clearInterval(intervalCek);

                                // Ubah Animasi Radar menjadi Centang Hijau Siap Diambil
                                const iconWrap = document.getElementById('statusIconWrapper');
                                iconWrap.className = 'ready-circle';
                                iconWrap.innerHTML = '<i class="bi bi-check-lg fs-1"></i>';

                                document.getElementById('statusHeading').innerText = 'Peralatan Siap Diambil!';
                                document.getElementById('statusSubheading').innerText = 'Semua peralatan Anda telah selesai dicek kelengkapannya. Silakan menuju Basecamp SipenCamp dengan membawa kartu identitas asli (KTP/KTM).';

                                // Update Stepper
                                const step2 = document.getElementById('step2Circle');
                                step2.className = 'rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold text-white mb-1';
                                step2.style.backgroundColor = '#10b981';

                                document.getElementById('lineStep3').classList.add('active');

                                const step3 = document.getElementById('step3Circle');
                                step3.className = 'rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold text-white mb-1';
                                step3.style.backgroundColor = '#064e3b';

                                const step3Lbl = document.getElementById('step3Label');
                                step3Lbl.classList.remove('text-muted');
                                step3Lbl.classList.add('text-success');

                                // Munculkan Kartu Rating Layanan
                                document.getElementById('cardRatingLayanan').classList.remove('d-none');

                                // Notifikasi Toast
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'success',
                                        title: 'Peralatan Anda sudah siap diambil!',
                                        showConfirmButton: false,
                                        timer: 4000
                                    });
                                }
                            }
                        })
                        .catch(() => { });
                }, 5000);
            }
        });
    </script>
@endsection