@extends('layouts.frontend')

@section('content')

@php
    $daftarArtikel = [
        'cara-sewa' => [
            'badge' => 'Bantuan',
            'judul' => 'Cara Pemesanan di SipenCamp',
            'penulis' => 'Admin SipenCamp',
            'tanggal' => '01 Des 2026',
            'durasi_baca' => '2 mnt baca',
            'gambar' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1400&q=80',
            'subjudul' => 'Panduan Penyewaan Peralatan di SipenCamp',
            'pembuka' => 'Sebagai penyedia layanan penyewaan peralatan pendakian dan camping di Banjarbaru, SipenCamp memberikan kemudahan dan kenyamanan dalam setiap proses pemesanan tanpa harus ribet mendaftar member. Berikut langkah-langkah yang perlu Anda ikuti:',
            'poin' => [
                [
                    'judul' => 'Periksa Ketersediaan & Tentukan Jadwal Sewa',
                    'isi' => 'Kunjungi halaman Beranda atau Katalog SipenCamp, lalu atur Tanggal Ambil dan Durasi Sewa sesuai rencana petualangan Anda. Tanggal maksimal pengembalian akan dihitung secara otomatis oleh sistem.',
                    'sub' => []
                ],
                [
                    'judul' => 'Pilih Peralatan atau Paket Hemat',
                    'isi' => 'Anda dapat menyewa peralatan secara satuan maupun memilih Paket Hemat yang sudah lengkap. Klik tombol (+) untuk memasukkan perlengkapan ke dalam keranjang belanja Anda.',
                    'sub' => [
                        'Gunakan fitur filter kategori di halaman Katalog untuk mencari tenda, carrier, alat masak, atau perlengkapan lainnya dengan cepat.',
                        'Anda juga bisa memanfaatkan fitur Tanya AI Planner di pojok kanan bawah untuk meminta rekomendasi perlengkapan sesuai tujuan camping Anda.'
                    ]
                ],
                [
                    'judul' => 'Lakukan Checkout & Konfirmasi Pesanan',
                    'isi' => 'Buka ikon keranjang di pojok kanan atas, periksa kembali daftar barang serta total biaya sewa, lalu lanjutkan ke proses Checkout.',
                    'sub' => [
                        'Isi data penyewa dengan benar dan selesaikan pembayaran sesuai instruksi yang tertera.',
                        'Konfirmasikan pesanan Anda kepada admin SipenCamp melalui WhatsApp agar peralatan segera disiapkan.'
                    ]
                ],
                [
                    'judul' => 'Pengambilan Peralatan di Banjarbaru',
                    'isi' => 'Datang ke lokasi pengambilan SipenCamp di Banjarbaru sesuai jadwal yang telah dipilih (pukul 08.00 – 22.00 WITA).',
                    'sub' => [
                        'Siapkan kartu identitas asli (KTP / KTM / SIM) yang masih berlaku sebagai jaminan selama masa penyewaan.',
                        'Cek kondisi fisik dan kelengkapan barang bersama admin sebelum dibawa pulang.'
                    ]
                ],
                [
                    'judul' => 'Gunakan Peralatan dengan Tanggung Jawab',
                    'isi' => 'Selama masa sewa, harap gunakan seluruh perlengkapan sesuai fungsinya dan jaga kebersihan maupun keutuhannya.',
                    'sub' => [
                        'Hindari mendirikan tenda terlalu dekat dengan api unggun atau bara api.',
                        'Segera hubungi admin apabila terjadi kendala teknis di lapangan.'
                    ]
                ],
                [
                    'judul' => 'Pengembalian Peralatan',
                    'isi' => 'Kembalikan peralatan sesuai batas waktu maksimal pengembalian yang tertera pada nota sewa Anda.',
                    'sub' => [
                        'Peralatan tidak perlu dicuci sebelum dikembalikan; tim SipenCamp akan menangani proses pencucian dan sterilisasi.',
                        'Kartu identitas jaminan akan langsung dikembalikan setelah pengecekan kelengkapan alat selesai.'
                    ]
                ]
            ]
        ],

        'cara-booking-online' => [
            'badge' => 'Panduan',
            'judul' => 'Cara Booking Online di Website',
            'penulis' => 'Admin SipenCamp',
            'tanggal' => '01 Des 2026',
            'durasi_baca' => '1 mnt baca',
            'gambar' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1400&q=80',
            'subjudul' => 'Langkah Praktis Booking Online Tanpa Antre',
            'pembuka' => 'Pemesanan online di SipenCamp dirancang langsung tanpa kewajiban membuat akun member terlebih dahulu. Ikuti alur singkat berikut:',
            'poin' => [
                [
                    'judul' => 'Atur Tanggal & Durasi di Kotak Pencarian',
                    'isi' => 'Pada halaman utama atau halaman Katalog, pilih tanggal pengambilan alat dan berapa hari Anda akan menyewa, lalu klik tombol ikon kaca pembesar.',
                    'sub' => []
                ],
                [
                    'judul' => 'Masukkan Gear ke Keranjang',
                    'isi' => 'Pilih barang satuan atau paket camping yang dibutuhkan dengan menekan tombol bulat (+) di samping harga produk.',
                    'sub' => [
                        'Jumlah unit barang dapat disesuaikan kembali di dalam halaman Keranjang.'
                    ]
                ],
                [
                    'judul' => 'Checkout & Pembayaran',
                    'isi' => 'Klik ikon keranjang di pojok kanan atas, klik Checkout, lengkapi nama dan nomor WhatsApp aktif Anda, lalu kirim bukti pembayaran untuk mengunci jadwal.',
                    'sub' => []
                ]
            ]
        ],

        'cara-pengembalian' => [
            'badge' => 'Prosedur',
            'judul' => 'Cara Pengembalian Alat di SipenCamp',
            'penulis' => 'Admin SipenCamp',
            'tanggal' => '01 Des 2026',
            'durasi_baca' => '2 mnt baca',
            'gambar' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1400&q=80',
            'subjudul' => 'Prosedur Pengembalian & Pengecekan Gear',
            'pembuka' => 'Agar proses pengembalian berjalan cepat dan deposit/identitas Anda segera dikembalikan, perhatikan hal-hal berikut:',
            'poin' => [
                [
                    'judul' => 'Perhatikan Batas Waktu Pengembalian',
                    'isi' => 'Pengembalian dilakukan sesuai tanggal yang tercatat pada sistem. Jika berencana memperpanjang durasi sewa, harap konfirmasi ke WhatsApp admin minimal H-1 sebelum jadwal kembali.',
                    'sub' => []
                ],
                [
                    'judul' => 'Pastikan Kelengkapan Komponen',
                    'isi' => 'Kumpulkan kembali seluruh bagian kecil peralatan seperti pasak tenda, tali guyline, frame, cover tas, serta sarung matras ke dalam tas masing-masing.',
                    'sub' => [
                        'Tidak perlu mencuci tenda atau sleeping bag; cukup bersihkan dari sisa tanah besar atau sampah makanan.'
                    ]
                ],
                [
                    'judul' => 'Pengecekan Bersama Admin',
                    'isi' => 'Serahkan peralatan di lokasi SipenCamp Banjarbaru. Admin akan memeriksa kondisi fisik alat dan mengembalikan kartu identitas jaminan Anda.',
                    'sub' => []
                ]
            ]
        ],

        'syarat-ketentuan' => [
            'badge' => 'Aturan Sewa',
            'judul' => 'Syarat dan Ketentuan Penyewaan',
            'penulis' => 'Admin SipenCamp',
            'tanggal' => '01 Des 2026',
            'durasi_baca' => '2 mnt baca',
            'gambar' => 'https://images.unsplash.com/photo-1510312305653-8ed4962ae754?auto=format&fit=crop&w=1400&q=80',
            'subjudul' => 'Ketentuan Umum Penyewa SipenCamp Banjarbaru',
            'pembuka' => 'Dengan melakukan pemesanan di SipenCamp, penyewa dianggap telah membaca dan menyetujui ketentuan berikut:',
            'poin' => [
                [
                    'judul' => 'Jaminan Identitas Asli',
                    'isi' => 'Setiap transaksi penyewaan wajib meninggalkan 1 (satu) kartu identitas asli yang masih berlaku (KTP, KTM, atau SIM) berdomisili Kalimantan Selatan atau identitas mahasiswa aktif.',
                    'sub' => []
                ],
                [
                    'judul' => 'Keterlambatan Pengembalian',
                    'isi' => 'Keterlambatan pengembalian tanpa konfirmasi perpanjangan sebelumnya akan dikenakan biaya sewa tambahan sesuai tarif harian yang berlaku.',
                    'sub' => []
                ],
                [
                    'judul' => 'Kerusakan dan Kehilangan Barang',
                    'isi' => 'Penyewa bertanggung jawab penuh atas peralatan selama masa sewa berlangsung.',
                    'sub' => [
                        'Kerusakan ringan/berat akibat kelalaian (seperti kain tenda berlubang terkena bara rokok/api, frame patah akibat kesalahan pemasangan) akan dikenakan biaya perbaikan sesuai tingkat kerusakan.',
                        'Kehilangan peralatan atau komponen wajib diganti sesuai harga barang yang berlaku.'
                    ]
                ]
            ]
        ],

        'tentang-kami' => [
            'badge' => 'Profil',
            'judul' => 'Tentang SipenCamp Banjarbaru',
            'penulis' => 'Admin SipenCamp',
            'tanggal' => '01 Des 2026',
            'durasi_baca' => '1 mnt baca',
            'gambar' => 'https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=1400&q=80',
            'subjudul' => 'Partner Petualangan Alam Anda di Kalimantan Selatan',
            'pembuka' => 'SipenCamp hadir untuk memudahkan para pendaki, mahasiswa, dan pecinta kegiatan alam bebas di Banjarbaru dan sekitarnya mendapatkan perlengkapan camping berkualitas dengan harga ramah di kantong.',
            'poin' => [
                [
                    'judul' => 'Peralatan Bersih, Wangi & Terawat',
                    'isi' => 'Setiap tenda, sleeping bag, dan alat masak selalu dibersihkan, dikeringkan, serta diperiksa kelayakannya setelah digunakan sehingga siap pakai kapan saja.',
                    'sub' => []
                ],
                [
                    'judul' => 'Didukung Fitur AI Planner',
                    'isi' => 'Bingung menentukan perlengkapan untuk camping pertama kali? Gunakan asisten AI Planner kami untuk mendapatkan rekomendasi paket dan peralatan yang paling sesuai dengan jumlah peserta dan lokasi tujuan.',
                    'sub' => []
                ]
            ]
        ],

        'kebijakan-privasi' => [
            'badge' => 'Privasi',
            'judul' => 'Kebijakan Privasi SipenCamp',
            'penulis' => 'Admin SipenCamp',
            'tanggal' => '01 Des 2026',
            'durasi_baca' => '2 mnt baca',
            'gambar' => 'https://images.unsplash.com/photo-1504851149312-7a075b496cc7?auto=format&fit=crop&w=1400&q=80',
            'subjudul' => 'Perlindungan Data & Identitas Penyewa',
            'pembuka' => 'SipenCamp berkomitmen menjaga kerahasiaan dan keamanan data pribadi setiap pelanggan yang melakukan penyewaan peralatan camping di Banjarbaru:',
            'poin' => [
                [
                    'judul' => 'Data yang Dikumpulkan Saat Pemesanan',
                    'isi' => 'Kami hanya mengumpulkan informasi yang diperlukan untuk memproses transaksi penyewaan dan komunikasi pengambilan maupun pengembalian barang.',
                    'sub' => [
                        'Nama lengkap penyewa dan nomor WhatsApp aktif untuk konfirmasi pesanan.',
                        'Data jadwal pengambilan, durasi sewa, serta daftar peralatan yang disewa.',
                        'Kartu identitas asli (KTP / KTM / SIM) yang dititipkan sementara sebagai jaminan fisik selama masa sewa berlangsung.'
                    ]
                ],
                [
                    'judul' => 'Penggunaan Informasi Pelanggan',
                    'isi' => 'Informasi yang Anda berikan digunakan secara terbatas untuk keperluan operasional layanan SipenCamp.',
                    'sub' => [
                        'Memverifikasi jadwal booking dan menyiapkan peralatan sebelum Anda tiba di lokasi.',
                        'Mengirimkan pengingat jadwal pengembalian melalui WhatsApp.',
                        'Kami tidak pernah menjual, menyewakan, atau membagikan data pribadi Anda kepada pihak ketiga mana pun.'
                    ]
                ],
                [
                    'judul' => 'Pengembalian Jaminan Identitas',
                    'isi' => 'Kartu identitas asli yang dititipkan disimpan secara aman oleh admin SipenCamp dan wajib dikembalikan langsung kepada penyewa begitu peralatan selesai dicek saat pengembalian.',
                    'sub' => []
                ]
            ]
        ],
    ];
    
    // Ambil artikel sesuai slug, jika tidak ditemukan arahkan ke cara-sewa
    $slugAktif = (isset($slug) && is_string($slug) && array_key_exists($slug, $daftarArtikel)) ? $slug : 'cara-sewa';
    $aktif = $daftarArtikel[$slugAktif];
@endphp

<section class="py-4 py-md-5 bg-white">
    <div class="container" style="max-width: 1140px;">
        
        <!-- 1. HERO BANNER ARTIKEL (ROUNDED) -->
        <div class="rounded-4 overflow-hidden position-relative text-white d-flex align-items-center mb-5 shadow-sm" style="min-height: 290px; background: linear-gradient(rgba(15, 23, 42, 0.58), rgba(15, 23, 42, 0.72)), url('{{ $aktif['gambar'] }}') center/cover no-repeat;">
            <div class="p-4 p-md-5">
                <span class="badge bg-white text-dark fw-semibold px-3 py-2 rounded-3 mb-3" style="font-size: 0.78rem;">
                    {{ $aktif['badge'] }}
                </span>
                <h1 class="fw-bold text-white mb-3" style="font-size: clamp(1.75rem, 3vw, 2.5rem);">
                    {{ $aktif['judul'] }}
                </h1>
            </div>
        </div>

        <!-- 2. KONTEN ARTIKEL (KIRI) & SIDEBAR ARTIKEL TERKAIT (KANAN) -->
        <div class="row g-5">
            <!-- Kolom Kiri: Isi Panduan -->
            <div class="col-lg-8">
                <div class="text-center text-md-start mb-4">
                    <span class="text-uppercase fw-bold text-muted d-block mb-1" style="font-size: 0.75rem; letter-spacing: 1.5px;">
                        {{ $aktif['badge'] }}
                    </span>
                    <h3 class="fw-bold text-dark mb-3" style="font-size: 1.55rem;">
                        {{ $aktif['subjudul'] }}
                    </h3>
                    <p class="text-muted" style="font-size: 0.9rem; line-height: 1.7;">
                        {{ $aktif['pembuka'] }}
                    </p>
                </div>

                <!-- Daftar Langkah / Poin -->
                <ol class="ps-3 d-flex flex-column gap-4 text-dark" style="font-size: 0.9rem;">
                    @foreach ($aktif['poin'] as $poin)
                        <li class="ps-2">
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">{{ $poin['judul'] }}</h6>
                            <p class="text-muted mb-2" style="line-height: 1.65;">{{ $poin['isi'] }}</p>

                            @if (!empty($poin['sub']))
                                <ul class="text-muted d-flex flex-column gap-1 ps-3" style="font-size: 0.86rem; line-height: 1.6;">
                                    @foreach ($poin['sub'] as $subItem)
                                        <li>{{ $subItem }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>

            <!-- Kolom Kanan: Sidebar Artikel Terkait -->
            <div class="col-lg-4">
                <div class="card border rounded-4 p-4 shadow-sm sticky-top" style="top: 85px; z-index: 1;">
                    <h5 class="fw-bold text-dark pb-3 mb-3 border-bottom" style="font-size: 1.05rem;">
                        Artikel Terkait
                    </h5>

                    <div class="d-flex flex-column gap-3">
                        @foreach ($daftarArtikel as $key => $art)
                            @if ($key !== $slugAktif)
                                <a href="{{ route('panduan.show', $key) }}" class="text-decoration-none artikel-terkait-item pb-2">
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem; line-height: 1.4;">
                                        {{ $art['judul'] }}
                                    </h6>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
    .artikel-terkait-item h6 {
        transition: color 0.2s ease;
    }
    .artikel-terkait-item:hover h6 {
        color: #16a34a !important;
    }
</style>
@endsection